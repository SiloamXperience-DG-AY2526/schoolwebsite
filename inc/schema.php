<?php
/**
 * Structured data (JSON-LD).
 *
 * - EducationalOrganization on every page: name, URL, logo and contact details, each only when set
 *   (site title, Site Logo, SVLTI Settings > Contact / Social).
 * - Course on single course pages, Event on single events (only when a start date is set, since
 *   Google needs one), BreadcrumbList on every page below the home page.
 * - No SEO plugin: the theme prints one <script type="application/ld+json"> with an @graph.
 * - Rank Math: our nodes are merged into Rank Math's own graph (rank_math/json_ld) and only for
 *   types Rank Math has not already output, so nothing is duplicated.
 * - Yoast: Yoast always prints the organisation and breadcrumbs, so the theme adds only Course/Event.
 */

defined('ABSPATH') || exit;

/** Stable @id for the organisation node, so other nodes can point at it. */
function svlti_schema_org_id(): string
{
    return home_url('/#organization');
}

function svlti_schema_organization(): array
{
    $org = [
        '@type' => 'EducationalOrganization',
        '@id' => svlti_schema_org_id(),
        'name' => wp_strip_all_tags(get_bloginfo('name')),
        'url' => home_url('/'),
    ];
    $tagline = trim(wp_strip_all_tags(get_bloginfo('description')));
    if ($tagline !== '') {
        $org['description'] = $tagline;
    }
    $logo_id = (int) get_theme_mod('custom_logo');
    if (!$logo_id) {
        $logo_id = (int) get_option('site_logo');
    }
    $logo = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
    if ($logo) {
        $org['logo'] = $logo;
    }
    if (function_exists('svlti_setting')) {
        if (svlti_has_setting('contact_email')) {
            $org['email'] = svlti_setting('contact_email');
        }
        if (svlti_has_setting('contact_phone')) {
            $org['telephone'] = svlti_setting('contact_phone');
        }
        if (svlti_has_setting('contact_address')) {
            $org['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => preg_replace('/\s*,?\s*\R\s*/', ', ', svlti_setting('contact_address')),
            ];
        }
        $same_as = [];
        foreach (['social_facebook', 'social_instagram', 'social_linkedin', 'social_youtube'] as $key) {
            if (svlti_has_setting($key)) {
                $same_as[] = esc_url_raw(svlti_setting($key));
            }
        }
        if ($same_as) {
            $org['sameAs'] = $same_as;
        }
    }
    return $org;
}

/** Plain-text description of a post (excerpt or content), max ~300 chars. */
function svlti_schema_post_description(WP_Post $post): string
{
    $text = has_excerpt($post) ? $post->post_excerpt : $post->post_content;
    $text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags(strip_shortcodes(excerpt_remove_blocks($text)))));
    return $text === '' ? '' : wp_html_excerpt($text, 300, '…');
}

function svlti_schema_course(WP_Post $post): array
{
    $node = [
        '@type' => 'Course',
        '@id' => get_permalink($post) . '#course',
        'name' => wp_strip_all_tags(get_the_title($post)),
        'url' => get_permalink($post),
        'provider' => ['@id' => svlti_schema_org_id()],
    ];
    $desc = trim(wp_strip_all_tags((string) svlti_field('excerpt', $post->ID)));
    if ($desc === '') {
        $desc = svlti_schema_post_description($post);
    }
    // Google requires a description; fall back to a neutral sentence built from the title.
    $node['description'] = $desc !== '' ? $desc : sprintf(__('%1$s at %2$s.', 'svlti'), $node['name'], wp_strip_all_tags(get_bloginfo('name')));
    $image = get_the_post_thumbnail_url($post, 'full');
    if ($image) {
        $node['image'] = $image;
    }
    return $node;
}

/** ISO 8601 date from an ACF date_time_picker value (stored as Y-m-d H:i:s in site time). */
function svlti_schema_date($raw): string
{
    $raw = trim((string) $raw);
    if ($raw === '') {
        return '';
    }
    $date = DateTime::createFromFormat('Y-m-d H:i:s', $raw, wp_timezone());
    if (!$date) {
        $date = date_create($raw, wp_timezone());
    }
    return $date ? $date->format('c') : '';
}

function svlti_schema_event(WP_Post $post): array
{
    $start = svlti_schema_date(svlti_field('event_start', $post->ID, false));
    if ($start === '') {
        return [];
    }
    $node = [
        '@type' => 'Event',
        '@id' => get_permalink($post) . '#event',
        'name' => wp_strip_all_tags(get_the_title($post)),
        'url' => get_permalink($post),
        'startDate' => $start,
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'organizer' => ['@id' => svlti_schema_org_id()],
    ];
    $end = svlti_schema_date(svlti_field('event_end', $post->ID, false));
    if ($end !== '') {
        $node['endDate'] = $end;
    }
    $location = trim(wp_strip_all_tags((string) svlti_field('event_location', $post->ID)));
    if ($location !== '') {
        $node['location'] = ['@type' => 'Place', 'name' => $location, 'address' => $location];
    }
    $desc = svlti_schema_post_description($post);
    if ($desc !== '') {
        $node['description'] = $desc;
    }
    $image = get_the_post_thumbnail_url($post, 'full');
    if ($image) {
        $node['image'] = $image;
    }
    return $node;
}

/** Listing page (path) that each post type lives under, used for the middle breadcrumb. */
function svlti_schema_listing_pages(): array
{
    return apply_filters('svlti_schema_listing_pages', [
        'course' => 'curriculum/courses',
        'upcoming-events' => 'resources/events',
        'blogs' => 'resources/news',
        'job' => 'resources/internships',
        'volunteer-project' => 'get-involved/volunteer',
    ]);
}

/** Breadcrumb trail for the current request as [name, url] pairs, or [] on the home page. */
function svlti_schema_breadcrumb_trail(): array
{
    if (is_front_page() || is_404()) {
        return [];
    }
    $trail = [[__('Home', 'svlti'), home_url('/')]];
    $add_page_chain = static function ($page) use (&$trail) {
        if (!$page instanceof WP_Post) {
            return;
        }
        foreach (array_reverse(get_post_ancestors($page)) as $ancestor_id) {
            $trail[] = [get_the_title($ancestor_id), get_permalink($ancestor_id)];
        }
        $trail[] = [get_the_title($page), get_permalink($page)];
    };

    if (is_singular()) {
        $post = get_queried_object();
        if (!$post instanceof WP_Post) {
            return [];
        }
        if ($post->post_type === 'page') {
            $add_page_chain($post);
        } else {
            $map = svlti_schema_listing_pages();
            $listing = isset($map[$post->post_type]) ? get_page_by_path($map[$post->post_type]) : null;
            if ($listing instanceof WP_Post && $listing->post_status === 'publish') {
                $add_page_chain($listing);
            }
            $trail[] = [get_the_title($post), get_permalink($post)];
        }
    } elseif (is_home()) {
        $page_id = (int) get_option('page_for_posts');
        if ($page_id) {
            $add_page_chain(get_post($page_id));
        }
    } elseif (is_search()) {
        /* translators: %s: search terms */
        $trail[] = [sprintf(__('Search results for "%s"', 'svlti'), get_search_query(false)), get_search_link()];
    } elseif (is_category() || is_tag() || is_tax()) {
        $link = get_term_link(get_queried_object());
        if (!is_wp_error($link)) {
            $trail[] = [single_term_title('', false), $link];
        }
    } elseif (is_post_type_archive()) {
        $link = get_post_type_archive_link(get_query_var('post_type'));
        if ($link) {
            $trail[] = [post_type_archive_title('', false), $link];
        }
    }
    return count($trail) > 1 ? $trail : [];
}

function svlti_schema_breadcrumbs(): array
{
    $trail = svlti_schema_breadcrumb_trail();
    if (!$trail) {
        return [];
    }
    $items = [];
    foreach (array_values($trail) as $i => $crumb) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => wp_strip_all_tags((string) $crumb[0]),
            'item' => (string) $crumb[1],
        ];
    }
    $last = end($trail);
    return ['@type' => 'BreadcrumbList', '@id' => (string) $last[1] . '#breadcrumb', 'itemListElement' => $items];
}

/**
 * The theme's nodes for this request, keyed by schema type.
 *
 * @param string[] $skip Types another plugin already outputs.
 */
function svlti_schema_nodes(array $skip = []): array
{
    $nodes = [];
    $want = static function (string $type) use ($skip) {
        return !in_array($type, $skip, true);
    };
    $with_org = $want('EducationalOrganization');
    if ($with_org) {
        $nodes['EducationalOrganization'] = svlti_schema_organization();
    }
    if (is_singular('course') && $want('Course')) {
        $nodes['Course'] = svlti_schema_course(get_queried_object());
    }
    if (is_singular('upcoming-events') && $want('Event')) {
        $event = svlti_schema_event(get_queried_object());
        if ($event) {
            $nodes['Event'] = $event;
        }
    }
    if ($want('BreadcrumbList')) {
        $breadcrumbs = svlti_schema_breadcrumbs();
        if ($breadcrumbs) {
            $nodes['BreadcrumbList'] = $breadcrumbs;
        }
    }
    // Course/Event point at the organisation node by @id; inline it when the theme is not printing that node.
    if (!$with_org) {
        $inline = ['@type' => 'EducationalOrganization', 'name' => wp_strip_all_tags(get_bloginfo('name')), 'url' => home_url('/')];
        if (isset($nodes['Course'])) {
            $nodes['Course']['provider'] = $inline;
        }
        if (isset($nodes['Event'])) {
            $nodes['Event']['organizer'] = $inline;
        }
    }
    return apply_filters('svlti_schema_nodes', $nodes);
}

/** Every @type found anywhere in a (Rank Math) JSON-LD array. */
function svlti_schema_types_in($data): array
{
    $types = [];
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            if ($key === '@type') {
                foreach ((array) $value as $t) {
                    $types[] = (string) $t;
                }
            } elseif (is_array($value)) {
                $types = array_merge($types, svlti_schema_types_in($value));
            }
        }
    }
    return array_values(array_unique($types));
}

// Rank Math: add only the types it has not output itself. Any organisation-like node counts as ours.
add_filter(
    'rank_math/json_ld',
    function ($data) {
        if (!is_array($data)) {
            return $data;
        }
        $skip = svlti_schema_types_in($data);
        if (array_intersect($skip, ['Organization', 'EducationalOrganization', 'CollegeOrUniversity', 'School'])) {
            $skip[] = 'EducationalOrganization';
        }
        foreach (svlti_schema_nodes($skip) as $type => $node) {
            $data['svlti' . $type] = $node;
        }
        return $data;
    },
    999
);

// No SEO plugin (or Yoast): the theme prints its own graph.
add_action(
    'wp_head',
    function () {
        if (defined('RANK_MATH_VERSION') || class_exists('RankMath')) {
            return;
        }
        $skip = defined('WPSEO_VERSION') ? ['EducationalOrganization', 'BreadcrumbList'] : [];
        $nodes = array_values(svlti_schema_nodes($skip));
        if (!$nodes) {
            return;
        }
        $json = wp_json_encode(
            ['@context' => 'https://schema.org', '@graph' => $nodes],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
        );
        if ($json) {
            echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON with < > & hex-escaped.
        }
    },
    20
);
