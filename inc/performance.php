<?php
/**
 * Performance and SEO helpers.
 *
 * - DM Sans is self-hosted (no third-party font CSS, no render-blocking request).
 * - Theme images get width/height (no layout shift), decoding="async", and are lazy-loaded.
 *   The first large image on a page is treated as the LCP image: eager + fetchpriority="high".
 * - Meta description fallback (used when Rank Math / Yoast gives none, or is not installed).
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ---------------------------------------------------------------- Fonts */

function svlti_font_css(): string
{
    $uri = esc_url(get_template_directory_uri() . '/assets/fonts/');
    return "@font-face{font-family:'DM Sans';font-style:normal;font-weight:100 1000;font-display:swap;src:url({$uri}dm-sans-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF}"
        . "@font-face{font-family:'DM Sans';font-style:normal;font-weight:100 1000;font-display:swap;src:url({$uri}dm-sans-latin.woff2) format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}"
        // Display face for page and section headings (SIL Open Font License, assets/fonts/OFL-bricolage.txt)
        . "@font-face{font-family:'Bricolage Grotesque';font-style:normal;font-weight:500 800;font-display:swap;src:url({$uri}bricolage-grotesque-latin.woff2) format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}";
}

add_action('wp_head', function () {
    $uri = get_template_directory_uri() . '/assets/fonts/dm-sans-latin.woff2';
    echo '<link rel="preload" href="' . esc_url($uri) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    $display = get_template_directory_uri() . '/assets/fonts/bricolage-grotesque-latin.woff2';
    echo '<link rel="preload" href="' . esc_url($display) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<style id="svlti-fonts">' . svlti_font_css() . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}, 2);

/* ----------------------------------------------------- Core extras we do not use */

add_action('init', function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
});

// Inline core block CSS up to 50 KB per page (default 20 KB) so the navigation block's stylesheet
// is inlined instead of being one more render-blocking request.
add_filter('styles_inline_size_limit', function () {
    return 50000;
});

/* --------------------------------------------------------------- Images */

/** [width, height] of a theme image from its URL, or null. */
function svlti_theme_image_size(string $src): ?array
{
    static $cache = array();
    $base = get_template_directory_uri() . '/';
    if (strpos($src, $base) !== 0) {
        return null;
    }
    $rel = rawurldecode(strtok(substr($src, strlen($base)), '?#'));
    if (isset($cache[$rel])) {
        return $cache[$rel];
    }
    $path = get_template_directory() . '/' . $rel;
    $size = is_file($path) ? @getimagesize($path) : false;
    return $cache[$rel] = $size ? array((int) $size[0], (int) $size[1]) : null;
}

/**
 * srcset for a theme image from the smaller copies written by dev/image-variants.mjs
 * (name-480w.webp, name-800w.webp next to the original). Empty when there are none.
 */
function svlti_theme_image_srcset(string $src, int $width): string
{
    $base = get_template_directory_uri() . '/';
    $rel = rawurldecode(strtok(substr($src, strlen($base)), '?#'));
    $stem = preg_replace('/\.(webp|png|jpe?g)$/i', '', $rel);
    if ($stem === $rel || preg_match('/-\d+w$/', $stem)) {
        return '';
    }
    $dir = get_template_directory() . '/';
    $set = array();
    foreach (array(480, 800) as $w) {
        if ($w < $width && is_file($dir . $stem . '-' . $w . 'w.webp')) {
            $set[] = $base . str_replace('%2F', '/', rawurlencode($stem . '-' . $w . 'w.webp')) . ' ' . $w . 'w';
        }
    }
    if (!$set) {
        return '';
    }
    $set[] = strtok($src, '?#') . ' ' . $width . 'w';
    return implode(', ', $set);
}

/** True only for the first caller per request: that image is treated as the LCP image. */
function svlti_claim_lcp(): bool
{
    static $claimed = false;
    if ($claimed) {
        return false;
    }
    $claimed = true;
    return true;
}

/**
 * Preload a CSS background image that is the LCP element (e.g. the course cover). Call it from a
 * pattern: block templates render before wp_head, so the link lands in <head>.
 */
function svlti_preload_lcp_image(string $url): void
{
    if ($url === '' || did_action('wp_head') || !svlti_claim_lcp()) {
        return;
    }
    add_action('wp_head', function () use ($url) {
        echo '<link rel="preload" as="image" href="' . esc_url($url) . '" fetchpriority="high">' . "\n";
    }, 3);
}

function svlti_optimise_images($content)
{
    if (!is_string($content) || strpos($content, '<img') === false || is_admin()) {
        return $content;
    }

    $base = get_template_directory_uri() . '/';
    $p = new WP_HTML_Tag_Processor($content);
    while ($p->next_tag('IMG')) {
        $src = (string) $p->get_attribute('src');
        if (strpos($src, $base) !== 0) {
            continue;
        }
        $size = svlti_theme_image_size($src);
        $class = (string) $p->get_attribute('class');

        // Dimensions stop layout shift. Skip when CSS fixes the height but not the width.
        $fixed_height = preg_match('/(^|\s)([a-z0-9]+:)*h-(\[|\d)/', $class) && !preg_match('/(^|\s)([a-z0-9]+:)*(w-|size-)/', $class);
        if ($size && $p->get_attribute('width') === null && $p->get_attribute('height') === null && !$fixed_height) {
            $p->set_attribute('width', (string) $size[0]);
            $p->set_attribute('height', (string) $size[1]);
        }

        // Responsive copies: the browser picks the smallest file that fills the slot.
        $srcset = ($size && $p->get_attribute('srcset') === null) ? svlti_theme_image_srcset($src, $size[0]) : '';
        if ($srcset !== '') {
            $p->set_attribute('srcset', $srcset);
        }

        if ($p->get_attribute('loading') === null && $p->get_attribute('fetchpriority') === null) {
            if ($p->get_attribute('decoding') === null) {
                $p->set_attribute('decoding', 'async');
            }
            if (stripos($src, 'logo') !== false) {
                // header logo: eager by default
            } elseif ($size && $size[0] >= 300 && svlti_claim_lcp()) {
                // first big image = LCP candidate
                $p->set_attribute('fetchpriority', 'high');
            } else {
                $p->set_attribute('loading', 'lazy');
            }
        }

        if ($srcset !== '' && $p->get_attribute('sizes') === null) {
            // Never wider than the file itself; "auto" lets lazy images use their laid-out width.
            $sizes = sprintf('(max-width: %1$dpx) 100vw, %1$dpx', $size[0]);
            $p->set_attribute('sizes', $p->get_attribute('loading') === 'lazy' ? 'auto, ' . $sizes : $sizes);
        }
    }
    return $p->get_updated_html();
}
add_filter('render_block', 'svlti_optimise_images', 20);

/* -------------------------------------------------------- Meta description */

/** Plain-text description for the current request. */
function svlti_meta_description(): string
{
    $tagline = trim((string) get_bloginfo('description'));
    $name = get_bloginfo('name');
    $text = '';

    if (is_front_page()) {
        $text = $tagline !== '' ? $tagline : sprintf(__('%s: vocational learning and training for students in Cambodia.', 'svlti'), $name);
    } elseif (is_singular()) {
        $post = get_queried_object();
        if ($post instanceof WP_Post) {
            $text = has_excerpt($post) ? $post->post_excerpt : $post->post_content;
            $text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags(strip_shortcodes(excerpt_remove_blocks($text)))));
            if ($text === '') {
                $text = sprintf(__('%1$s at %2$s.', 'svlti'), get_the_title($post), $name);
            }
        }
    } elseif (is_post_type_archive() || is_tax() || is_category() || is_tag()) {
        $title = wp_strip_all_tags(get_the_archive_title());
        $term_desc = is_tax() || is_category() || is_tag() ? trim(wp_strip_all_tags(term_description())) : '';
        $text = $term_desc !== '' ? $term_desc : sprintf(__('%1$s at %2$s.', 'svlti'), $title, $name);
    } elseif (is_search()) {
        $text = sprintf(__('Search results at %s.', 'svlti'), $name);
    }

    return $text === '' ? '' : wp_html_excerpt($text, 155, '…');
}

// Rank Math: only fill in when its own description (page field or template) is empty.
add_filter('rank_math/frontend/description', function ($description) {
    return trim((string) $description) !== '' ? $description : svlti_meta_description();
});
add_filter('wpseo_metadesc', function ($description) {
    return trim((string) $description) !== '' ? $description : svlti_meta_description();
});

// No SEO plugin: the theme prints the tag itself.
add_action('wp', function () {
    if (function_exists('svlti_seo_plugin_active') && svlti_seo_plugin_active()) {
        return;
    }
    add_action('wp_head', function () {
        $d = svlti_meta_description();
        if ($d !== '') {
            echo '<meta name="description" content="' . esc_attr($d) . '" />' . "\n";
        }
    }, 1);
});
