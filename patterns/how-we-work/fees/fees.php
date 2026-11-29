<?php
/**
 * Title: Fees Section
 * Slug: svlti/fees
 */

defined('ABSPATH') || exit;

// Fee details are edited on the Fees page (ACF: Fees Page). Empty rows are hidden.
$page_id = get_queried_object_id();
$rows = function ($name, $required_keys) use ($page_id) {
    $out = [];
    $data = svlti_field($name, $page_id);
    foreach ((array) $data as $row) {
        if (!is_array($row)) continue; // e.g. ACF inactive: raw meta is a row count
        foreach ($required_keys as $k) {
            if (trim((string) ($row[$k] ?? '')) === '') continue 2;
        }
        $out[] = $row;
    }
    return $out;
};
$fee_rows      = $rows('fee_rows', ['course', 'amount']);
$schedule_rows = $rows('fee_schedule', ['instalment', 'due']);
$fee_faqs      = array_map(fn($r) => [$r['question'], $r['answer']], $rows('fee_faqs', ['question', 'answer']));
$has_anything  = $fee_rows || $schedule_rows || $fee_faqs;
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

  <!-- wp:paragraph {"className":"text-gray-800 leading-relaxed pb-5"} -->
  <p class="text-gray-800 font-medium leading-relaxed pb-5">
    We value openness and partnership with families. Our payment process is designed to be transparent, flexible, 
    and supportive, so every child’s learning journey can continue without stress.
  </p>
  <!-- /wp:paragraph -->

  <!-- wp:html -->
  <div class="flex flex-col gap-10 w-full">

    <?php if (!$has_anything) : ?>
    <p class="text-gray-800 font-medium">Fee details will be published soon.</p>
    <?php endif; ?>

    <?php if ($fee_rows) : ?>
    <section aria-labelledby="fees-breakdown">
      <h3 id="fees-breakdown" class="text-[20px] md:text-[24px] font-semibold text-[#1a3b5d] mb-4">Fee breakdown</h3>
      <div class="svlti-table-wrap">
        <table class="svlti-table">
          <caption class="sr-only">Fees per course</caption>
          <thead>
            <tr><th scope="col">Course</th><th scope="col">Fee</th><th scope="col">What it covers</th></tr>
          </thead>
          <tbody>
            <?php foreach ($fee_rows as $r) : ?>
            <tr><td><?= esc_html($r['course']) ?></td><td><?= esc_html($r['amount']) ?></td><td><?= esc_html($r['covers'] ?? '') ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($schedule_rows) : ?>
    <section aria-labelledby="fees-schedule">
      <h3 id="fees-schedule" class="text-[20px] md:text-[24px] font-semibold text-[#1a3b5d] mb-4">Payment schedule</h3>
      <div class="svlti-table-wrap">
        <table class="svlti-table">
          <caption class="sr-only">When payments are due</caption>
          <thead>
            <tr><th scope="col">Instalment</th><th scope="col">Due</th></tr>
          </thead>
          <tbody>
            <?php foreach ($schedule_rows as $r) : ?>
            <tr><td><?= esc_html($r['instalment']) ?></td><td><?= esc_html($r['due']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($fee_faqs) : ?>
    <section aria-labelledby="fees-faq">
      <h3 id="fees-faq" class="text-[20px] md:text-[24px] font-semibold text-[#1a3b5d] mb-4">Payments and financial help</h3>
      <?php svlti_accordion($fee_faqs, 'svlti-fee-faqs', 4); ?>
    </section>
    <?php endif; ?>

  </div>
  <!-- /wp:html -->

</div>
<!-- /wp:group -->
