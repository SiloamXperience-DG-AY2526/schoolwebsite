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
?>
<!-- wp:html -->
<a href="<?= esc_url(home_url('/resources/events/')) ?>" class="inline-block mb-4 text-dark-green font-medium">&larr; All events</a>
<?php if ($when || $location) : ?>
<ul class="list-none p-0 mb-6 text-base">
    <?php if ($when) : ?><li><strong>When:</strong> <?= esc_html($when) ?></li><?php endif; ?>
    <?php if ($location) : ?><li><strong>Where:</strong> <?= esc_html($location) ?></li><?php endif; ?>
</ul>
<?php endif; ?>
<!-- /wp:html -->
