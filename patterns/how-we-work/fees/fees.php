<?php
/**
 * Title: Fees Section
 * Slug: svlti/fees
 */

defined('ABSPATH') || exit;

// One row per published course that has a fee (Courses > edit a course > Fee). The text under the table is
// the page's own content (Pages > Fees); each Details block there becomes an accordion item.
$fee_rows = array();
foreach (get_posts(array('post_type' => 'course', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => array('menu_order' => 'ASC', 'title' => 'ASC'))) as $course) {
    $usd  = trim((string) svlti_field('course_fees', $course->ID));
    $riel = trim((string) svlti_field('course_fee_riel', $course->ID));
    if ($usd === '' && $riel === '') {
        continue;
    }
    $length     = svlti_field('duration_pt_1', $course->ID);
    $fee_rows[] = array(
        'course'   => array('url' => get_permalink($course), 'title' => get_the_title($course)),
        'length'   => $length ? $length . ' ' . svlti_field('duration_pt_2', $course->ID) : '',
        'usd'      => $usd,
        'riel'     => $riel,
        'includes' => trim((string) svlti_field('course_fee_includes', $course->ID)),
    );
}
// A column nobody has filled in is left out.
$columns = array_filter(
    array('length' => 'How long', 'usd' => 'Fee (US$)', 'riel' => 'Fee (riel)', 'includes' => 'What is included'),
    static fn($key) => array_filter(array_column($fee_rows, $key)) !== array(),
    ARRAY_FILTER_USE_KEY
);
$donate = svlti_has_setting('gift_levels') ? svlti_page_url('get-involved/donate') : '';
?>

<!-- wp:group {"className":"relative w-full","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group relative flex flex-col w-full">

  <!-- wp:heading {"level":1,"className":"text-[56px] font-semibold"} -->
  <h1 class="wp-block-heading text-[56px] text-left font-semibold">
    <span class="drop-shadow text-dark-green">Fees</span>
    <span class="text-black drop-shadow">&amp; </span>
    <span class="text-dark-green drop-shadow"> Payment Procedure</span>
  </h1>
  <!-- /wp:heading -->

  <!-- wp:html -->
  <div class="flex flex-col gap-10 w-full">

    <?php if (!$fee_rows) : ?>
    <p class="text-gray-800 font-medium">Fee details will be published soon.</p>
    <?php else : ?>
    <section aria-labelledby="fees-breakdown">
      <h2 id="fees-breakdown" class="text-[20px] md:text-[24px] font-semibold text-[#1a3b5d] mb-4">Course fees</h2>
      <div class="svlti-table-wrap">
        <table class="svlti-table">
          <caption class="sr-only">Fees per course</caption>
          <thead>
            <tr><th scope="col">Course</th><?php foreach ($columns as $label) : ?><th scope="col"><?= esc_html($label) ?></th><?php endforeach; ?></tr>
          </thead>
          <tbody>
            <?php foreach ($fee_rows as $r) : ?>
            <tr><td><a class="underline" href="<?= esc_url($r['course']['url']) ?>"><?= esc_html($r['course']['title']) ?></a></td><?php foreach (array_keys($columns) as $key) : ?><td><?= esc_html($r[$key]) ?></td><?php endforeach; ?></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
    <?php endif; ?>

    <?php svlti_page_accordion('svlti-fee-faqs', 'svlti/content-fees'); ?>

    <?php if ($donate !== '') : ?>
    <p class="svlti-page-text">Would you like to sponsor a student? <a href="<?= esc_url($donate) ?>#svlti-gifts">See what a gift pays for</a>.</p>
    <?php endif; ?>

  </div>
  <!-- /wp:html -->

</div>
<!-- /wp:group -->
