<?php

/**
 * Title: Home pathways
 * Slug: svlti/home-pathways
 * Categories: featured
 * Description: "Get started" cards linking to Courses, Volunteer and Donate. Each card shows only when its page exists and is published; with none, the section is not shown.
 */

defined('ABSPATH') || exit;

$svlti_paths = array(
    array('curriculum/courses', 'Explore our courses', 'Browse our vocational and life-skills courses and see how to enrol.'),
    array('get-involved/volunteer', 'Volunteer with us', 'Give your time and skills to one of our projects.'),
    array('get-involved/donate', 'Support our students', 'Make a donation to support students at SVLTI.'),
);

$svlti_items = '';
foreach ($svlti_paths as $svlti_path) {
    $svlti_url = function_exists('svlti_page_url') ? svlti_page_url($svlti_path[0]) : '';
    if ($svlti_url === '') {
        continue;
    }
    $svlti_items .= '<li class="svlti-hub-card"><a class="svlti-hub-card__link" href="' . esc_url($svlti_url) . '">'
        . '<span class="svlti-hub-card__title">' . esc_html($svlti_path[1]) . '</span>'
        . '<span class="svlti-hub-card__desc">' . esc_html($svlti_path[2]) . '</span>'
        . '</a></li>';
}

if ($svlti_items === '') {
    return;
}
?>

<!-- wp:html -->
<section class="home-pathways" aria-labelledby="home-pathways-title">
    <p class="home-eyebrow">Get started</p>
    <h2 id="home-pathways-title" class="home-section-title reveal">Where would you like to begin?</h2>
    <ul class="svlti-hub-links" data-reveal-stagger><?php echo $svlti_items; // phpcs:ignore WordPress.Security.EscapeOutput -- every part escaped above. ?></ul>
</section>
<!-- /wp:html -->
