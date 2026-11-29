<?php
/**
 * Canonical URLs.
 *
 * - Filter query args (?filter=, ?type=, ?category= ...) never appear in the canonical:
 *   a filtered listing points at the unfiltered listing.
 * - Pure pagination (?paged=N, N>1) is self-canonical.
 * - Rank Math / Yoast active: they print the tag; we only clean the URL (Rank Math filter).
 * - Neither active: the theme prints exactly one tag (core's rel_canonical is replaced).
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Query args that only filter a listing. */
function svlti_canonical_filter_args(): array
{
    return apply_filters('svlti_canonical_filter_args', ['filter', 'type', 'category', 'cat', 'tag', 's', 'sort', 'orderby', 'audience', 'level', 'year']);
}

function svlti_seo_plugin_active(): bool
{
    return defined('RANK_MATH_VERSION') || class_exists('RankMath') || defined('WPSEO_VERSION');
}

/** Canonical URL for the current request, or '' if none. */
function svlti_current_canonical(): string
{
    if (is_singular()) {
        $url = get_permalink(get_queried_object_id());
    } elseif (is_front_page() || is_home()) {
        $url = is_home() && !is_front_page() ? get_permalink(get_option('page_for_posts')) : home_url('/');
    } elseif (is_post_type_archive()) {
        $url = get_post_type_archive_link(get_query_var('post_type'));
    } elseif (is_author()) {
        $url = get_author_posts_url(get_queried_object_id());
    } elseif (is_category() || is_tag() || is_tax()) {
        $url = get_term_link(get_queried_object());
    } else {
        return '';
    }
    if (!$url || is_wp_error($url)) {
        return '';
    }

    $filtered = false;
    foreach (svlti_canonical_filter_args() as $arg) {
        if (isset($_GET[$arg]) && $_GET[$arg] !== '') {
            $filtered = true;
            break;
        }
    }
    $paged = max((int) get_query_var('paged'), isset($_GET['paged']) && is_scalar($_GET['paged']) ? absint(wp_unslash($_GET['paged'])) : 1, (int) get_query_var('page'));
    if (!$filtered && $paged > 1) {
        $url = add_query_arg('paged', $paged, $url);
    }
    return $url;
}

// Rank Math: keep its tag (one), but strip filters from it.
add_filter('rank_math/frontend/canonical', function ($canonical) {
    if (!$canonical) {
        return $canonical;
    }
    $url = svlti_current_canonical();
    return $url !== '' ? $url : $canonical;
});

// Yoast equivalent.
add_filter('wpseo_canonical', function ($canonical) {
    $url = svlti_current_canonical();
    return $url !== '' ? $url : $canonical;
});

// Fallback: only when no SEO plugin. Runs at wp so plugin constants are defined.
add_action('wp', function () {
    if (svlti_seo_plugin_active()) {
        return;
    }
    remove_action('wp_head', 'rel_canonical');
    add_action('wp_head', function () {
        $url = svlti_current_canonical();
        if ($url !== '') {
            echo '<link rel="canonical" href="' . esc_url($url) . '" />' . "\n";
        }
    }, 1);
});

/**
 * Share image for the current request: featured image on singular pages, otherwise the Site Logo
 * (then the site icon). '' when none is set; the tags are then simply left out.
 *
 * @return array{0:string,1:int,2:int} [url, width, height]
 */
function svlti_share_image(): array
{
    $ids = [];
    if (is_singular() && has_post_thumbnail(get_queried_object_id())) {
        $ids[] = (int) get_post_thumbnail_id(get_queried_object_id());
    }
    $ids[] = (int) get_theme_mod('custom_logo');
    $ids[] = (int) get_option('site_logo');
    $ids[] = (int) get_option('site_icon');
    foreach (array_filter($ids) as $id) {
        $img = wp_get_attachment_image_src($id, 'large');
        if ($img) {
            return [(string) $img[0], (int) $img[1], (int) $img[2]];
        }
    }
    return ['', 0, 0];
}

/** Open Graph + Twitter card tags. Only printed when no SEO plugin is active (Rank Math / Yoast print their own). */
function svlti_print_social_meta(): void
{
    if (is_404()) {
        return;
    }
    $site = wp_strip_all_tags(get_bloginfo('name'));
    $title = wp_strip_all_tags(wp_get_document_title());
    $desc = function_exists('svlti_meta_description') ? svlti_meta_description() : '';
    $url = svlti_current_canonical();
    if ($url === '') {
        $url = is_search() ? get_search_link() : home_url(add_query_arg([]));
    }
    [$image, $width, $height] = svlti_share_image();
    $type = is_singular() && !is_page() ? 'article' : 'website';

    $tags = [
        'og:locale' => str_replace('-', '_', get_bloginfo('language')),
        'og:type' => $type,
        'og:site_name' => $site,
        'og:title' => $title,
        'og:description' => $desc,
        'og:url' => $url,
        'og:image' => $image,
        'og:image:width' => $width ? (string) $width : '',
        'og:image:height' => $height ? (string) $height : '',
    ];
    foreach ($tags as $property => $content) {
        if ($content !== '') {
            $value = in_array($property, ['og:url', 'og:image'], true) ? esc_url($content) : esc_attr($content);
            echo '<meta property="' . esc_attr($property) . '" content="' . $value . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
        }
    }
    $twitter = [
        'twitter:card' => $image !== '' ? 'summary_large_image' : 'summary',
        'twitter:title' => $title,
        'twitter:description' => $desc,
        'twitter:image' => $image,
    ];
    foreach ($twitter as $name => $content) {
        if ($content !== '') {
            $value = $name === 'twitter:image' ? esc_url($content) : esc_attr($content);
            echo '<meta name="' . esc_attr($name) . '" content="' . $value . '" />' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
        }
    }
}

add_action('wp', function () {
    if (!svlti_seo_plugin_active()) {
        add_action('wp_head', 'svlti_print_social_meta', 5);
    }
});
