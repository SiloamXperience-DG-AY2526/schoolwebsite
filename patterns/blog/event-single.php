<?php
/**
 * Title: Event Single
 * Slug: svlti/event-single
 * Inserter: false
 */

defined('ABSPATH') || exit;

$post_id = get_queried_object_id();
$start_raw = $post_id ? svlti_field('event_start', $post_id, false) : '';
$end_raw   = $post_id ? svlti_field('event_end', $post_id, false) : '';
$location  = $post_id ? svlti_field('event_location', $post_id) : '';
$start_ts  = $start_raw ? strtotime($start_raw) : 0;
$end_ts    = $end_raw ? strtotime($end_raw) : 0;
$when = '';
if ($start_ts) {
    $when = date_i18n('l, j F Y', $start_ts) . ', ' . date_i18n('g:i A', $start_ts);
    if ($end_ts) {
        $when .= ' - ' . date_i18n('g:i A', $end_ts);
    }
}
$cost     = $post_id ? trim((string) svlti_field('event_cost', $post_id)) : '';
$result   = $post_id ? trim((string) svlti_field('event_result', $post_id)) : '';
$is_past  = $start_ts && $start_ts < strtotime(current_time('mysql'));
$register = $post_id && !$is_past ? trim((string) svlti_field('event_register_url', $post_id)) : '';
$who      = $post_id ? get_the_terms($post_id, 'event-audience') : [];
$who      = is_array($who) ? implode(', ', wp_list_pluck($who, 'name')) : '';
?>
<!-- wp:html -->
<a href="<?= esc_url(home_url('/resources/events/')) ?>" class="inline-block mb-4 text-dark-green font-medium">&larr; All events</a>
<?php if ($when || $location || $cost || $who || ($is_past && $result)) : ?>
<ul class="list-none p-0 mb-6 text-base">
    <?php if ($when) : ?><li><strong>When:</strong> <?= esc_html($when) ?></li><?php endif; ?>
    <?php if ($location) : ?><li><strong>Where:</strong> <?= esc_html($location) ?></li><?php endif; ?>
    <?php if ($who) : ?><li><strong>Who it is for:</strong> <?= esc_html($who) ?></li><?php endif; ?>
    <?php if ($cost) : ?><li><strong>Cost:</strong> <?= esc_html($cost) ?></li><?php endif; ?>
    <?php if ($is_past && $result) : ?><li><strong>Result:</strong> <?= esc_html($result) ?></li><?php endif; ?>
</ul>
<?php endif; ?>
<?php if ($register) : ?>
<p class="mb-6"><a class="svlti-btn" href="<?= esc_url($register) ?>" target="_blank" rel="noopener noreferrer">Register<span class="screen-reader-text"> for this event (opens in new tab)</span></a></p>
<?php endif; ?>
<?php if ($is_past && has_post_thumbnail($post_id)) : ?>
<figure class="svlti-event-photo"><?= svlti_kses_image(get_the_post_thumbnail($post_id, 'large')) ?></figure>
<?php endif; ?>
<!-- /wp:html -->
