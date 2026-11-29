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
