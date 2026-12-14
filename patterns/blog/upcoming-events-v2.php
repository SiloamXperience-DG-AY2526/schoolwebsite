<?php
/**
 * Title: Events Listing
 * Slug: svlti/upcoming-events-v2
 * Categories: featured, events
 *
 * Upcoming events first (soonest first), optional type filter (event-audience
 * taxonomy), and a separate "Past events" list.
 */

defined('ABSPATH') || exit;

if (!function_exists('svlti_events_query')) {
    function svlti_events_query(string $when, string $type_slug = '', int $limit = 12, int $paged = 1): WP_Query
    {
        $upcoming = $when === 'upcoming';
        $args = [
            'post_type'      => 'upcoming-events',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'paged'          => max(1, $paged),
            'meta_key'       => 'event_start',
            'orderby'        => 'meta_value',
            'order'          => $upcoming ? 'ASC' : 'DESC',
            'meta_query'     => [
                [
                    'key'     => 'event_start',
                    'value'   => current_time('mysql'),
                    'compare' => $upcoming ? '>=' : '<',
                    'type'    => 'DATETIME',
                ],
            ],
        ];

        if ($type_slug !== '') {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'event-audience',
                    'field'    => 'slug',
                    'terms'    => [$type_slug],
                ],
            ];
        }

        return new WP_Query($args);
    }
}

if (!function_exists('svlti_format_event_card_data')) {
    function svlti_format_event_card_data($post_id)
    {
        $start_raw = svlti_field('event_start', $post_id, false);
        $end_raw   = svlti_field('event_end', $post_id, false);
        $loc       = svlti_field('event_location', $post_id);

        $start_ts = $start_raw ? strtotime($start_raw) : 0;
        $end_ts   = $end_raw ? strtotime($end_raw) : 0;

        $terms = get_the_terms($post_id, 'event-audience');

        return [
            'date'      => $start_ts ? date('j', $start_ts) : '',
            'month'     => $start_ts ? date('F Y', $start_ts) : '',
            'title'     => get_the_title($post_id),
            'time'      => ($start_ts && $end_ts)
                ? (date('g:i A', $start_ts) . ' - ' . date('g:i A', $end_ts))
                : ($start_ts ? date('g:i A', $start_ts) : ''),
            'location'  => $loc ?: '',
            'cost'      => trim((string) svlti_field('event_cost', $post_id)),
            'register'  => trim((string) svlti_field('event_register_url', $post_id)),
            'result'    => trim((string) svlti_field('event_result', $post_id)),
            'photo'     => get_the_post_thumbnail($post_id, 'medium_large', ['alt' => '']),
            'start_ts'  => $start_ts,
            'permalink' => get_permalink($post_id),
            'types'     => (is_array($terms) && !is_wp_error($terms)) ? wp_list_pluck($terms, 'name') : [],
        ];
    }
}

if (!function_exists('svlti_render_event_cards')) {
    function svlti_render_event_cards(WP_Query $query, bool $past = false): void
    {
        echo '<div class="events-grid grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>';
        $idx = 0;
        while ($query->have_posts()) {
            $query->the_post();
            $d = svlti_format_event_card_data(get_the_ID());
            $closest = (!$past && $idx === 0) ? 'closest' : '';
            $idx++;
            ?>
            <div class="event-card svlti-card <?= esc_attr($closest) ?><?= esc_attr($past ? ' is-past' : '') ?>">
                <?php if ($past && $d['photo']) : ?><div class="event-card__photo"><?= svlti_kses_image($d['photo']) ?></div><?php endif; ?>
                <p class="text-3xl font-bold text-black"><?= esc_html($d['date']) ?></p>
                <p class="text-lg font-semibold text-black"><?= esc_html($d['month']) ?></p>
                <h3 class="text-base font-bold text-black"><a class="svlti-card__link event-card__title" href="<?= esc_url($d['permalink']) ?>"><?= esc_html($d['title']) ?></a></h3>
                <?php if ($d['time'] && !$past) : ?><p class="text-sm"><?= esc_html($d['time']) ?></p><?php endif; ?>
                <?php if ($d['location']) : ?><p class="text-sm">@ <?= esc_html($d['location']) ?></p><?php endif; ?>
                <?php if ($d['types']) : ?><p class="text-sm">For: <?= esc_html(implode(', ', $d['types'])) ?></p><?php endif; ?>
                <?php if ($d['cost'] && !$past) : ?><p class="text-sm">Cost: <?= esc_html($d['cost']) ?></p><?php endif; ?>
                <?php if ($past && $d['result']) : ?><p class="text-sm font-semibold text-dark-green"><?= esc_html($d['result']) ?></p><?php endif; ?>
                <?php if ($d['register'] && !$past) : ?><p class="event-card__register"><a class="svlti-btn svlti-btn--sm" href="<?= esc_url($d['register']) ?>" target="_blank" rel="noopener noreferrer">Register<span class="screen-reader-text"> for <?= esc_html($d['title']) ?> (opens in new tab)</span></a></p><?php endif; ?>
            </div>
            <?php
        }
        echo '</div>';
        wp_reset_postdata();
    }
}

$ev_type = isset($_GET['type']) && !is_array($_GET['type']) ? sanitize_title(wp_unslash($_GET['type'])) : '';
$ev_terms = get_terms(['taxonomy' => 'event-audience', 'hide_empty' => true]);
if (is_wp_error($ev_terms)) {
    $ev_terms = [];
}
if ($ev_type !== '' && !in_array($ev_type, wp_list_pluck($ev_terms, 'slug'), true)) {
    $ev_type = '';
}

$ev_paged    = max(1, (int) get_query_var('paged', 1), isset($_GET['paged']) && is_scalar($_GET['paged']) ? absint(wp_unslash($_GET['paged'])) : 1);
$ev_upcoming = svlti_events_query('upcoming', $ev_type, 12, $ev_paged);
$ev_past     = svlti_events_query('past', $ev_type, 6);
$ev_base     = remove_query_arg(['paged', 'type']);
$ev_chip     = function (bool $active) {
    return 'inline-flex items-center px-4 py-2 rounded-full text-sm font-medium border no-underline '
        . ($active ? 'bg-[#247565] text-white border-[#247565]' : 'bg-white text-dark-green border-dark-green hover:bg-gray-50');
};
?>

<!-- wp:group {"className":"w-full py-6"} -->
<div class="wp-block-group w-full py-6">

    <!-- wp:html -->
    <?php if (count($ev_terms) > 0) : ?>
        <nav class="flex flex-wrap gap-2 mb-8" aria-label="Event types">
            <a href="<?= esc_url($ev_base) ?>" class="<?= esc_attr($ev_chip($ev_type === '')) ?>" <?= $ev_type === '' ? 'aria-current="true"' : '' ?>>All events</a>
            <?php foreach ($ev_terms as $t) : ?>
                <a href="<?= esc_url(add_query_arg('type', $t->slug, $ev_base)) ?>" class="<?= esc_attr($ev_chip($ev_type === $t->slug)) ?>" <?= $ev_type === $t->slug ? 'aria-current="true"' : '' ?>><?= esc_html($t->name) ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <h2 data-reveal class="mb-6 section-title" style="color:#207860">Upcoming events</h2>
    <?php if ($ev_upcoming->have_posts()) : ?>
        <?php svlti_render_event_cards($ev_upcoming); ?>
        <?php
        $ev_pages = (int) $ev_upcoming->max_num_pages;
        if ($ev_pages > 1) :
            $pbase = remove_query_arg('paged');
            $pbase .= (strpos($pbase, '?') === false ? '?' : '&') . 'paged=%#%';
            echo '<nav class="svlti-pagination mt-8 flex flex-wrap gap-2 justify-center" aria-label="Event pages">';
            echo wp_kses_post(paginate_links(['base' => $pbase, 'format' => '', 'total' => $ev_pages, 'current' => $ev_paged, 'prev_text' => 'Previous', 'next_text' => 'Next']));
            echo '</nav>';
        endif;
        ?>
    <?php else : ?>
        <?php
        if ($ev_type !== '') {
            echo svlti_empty_state('No upcoming events of this type right now.', $ev_base, 'Show all events'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
        } elseif (svlti_page_url('resources/news') !== '') {
            echo svlti_empty_state('No upcoming events right now. New events are added here as soon as they are planned.', svlti_page_url('resources/news'), 'Read our latest news'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
        } else {
            echo svlti_empty_state('No upcoming events right now. New events are added here as soon as they are planned.', home_url('/'), 'Go to the home page'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
        }
        ?>
    <?php endif; ?>

    <?php if ($ev_past->have_posts()) : ?>
        <h2 data-reveal class="mt-12 mb-6 section-title" style="color:#207860">Past events</h2>
        <?php svlti_render_event_cards($ev_past, true); ?>
    <?php endif; ?>
    <!-- /wp:html -->

</div>
<!-- /wp:group -->
