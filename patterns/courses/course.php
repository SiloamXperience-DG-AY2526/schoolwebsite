<?php
/**
 * Title: Course Page Feature Info
 * Slug: svlti/course
 */

defined('ABSPATH') || exit;

wp_enqueue_script('svlti-course-tabs'); // info tabs (assets/js/course-tabs.js)
?>

<?php

$post_id = get_queried_object_id();
if (!$post_id) {
  echo '<p>No course found.</p>';
  return;
}

// ACF & WP fields
$title = svlti_field('course_title', $post_id) ?: get_the_title($post_id); // unused
$post_title = get_the_title($post_id);


$cert    = svlti_field('certification', $post_id);
$excerpt = svlti_field('excerpt', $post_id); // unused
$content = get_post_field('post_content', $post_id);
$prereq  = svlti_field('prerequisites', $post_id);

$dur1 = svlti_field('duration_pt_1', $post_id);
$dur2 = svlti_field('duration_pt_2', $post_id);
$duration = $dur1 ? trim((string)$dur1 . ' ' . (string)$dur2) : ''; // the unit alone ("Weeks") says nothing

$learning_mode = svlti_field('learning_mode', $post_id);
$assessment    = svlti_field('assessment_type', $post_id);

$next_intake_raw = svlti_field('next_intake', $post_id);
$next_intake = $next_intake_raw ? date_i18n(get_option('date_format'), strtotime((string) $next_intake_raw)) : '';
$places_left = svlti_field('places_left', $post_id);

// ACF file field can return array OR URL depending on your setting
$brochure_file = svlti_field('brochure_file', $post_id);
$brochure_url = '';
if (is_array($brochure_file) && !empty($brochure_file['url'])) {
  $brochure_url = $brochure_file['url'];
} elseif (is_string($brochure_file)) {
  $brochure_url = $brochure_file;
}

// Featured image
$cover_url = '';
if (has_post_thumbnail($post_id)) {
  // 1536px is enough for a full-width cover and avoids serving a multi-MB original upload.
  $cover_url = get_the_post_thumbnail_url($post_id, '1536x1536');
}
// No photo: the brand gradient shows instead (.svlti-course-cover in components.css).
// The cover is a CSS background (found late by the browser) and is the LCP element: preload it.
if ($cover_url && function_exists('svlti_preload_lcp_image')) {
  svlti_preload_lcp_image($cover_url);
}

// If excerpt empty, fall back to trimmed post content (plain text)
if (!$excerpt) {
  $raw = get_post_field('post_content', $post_id);
  $excerpt = wp_trim_words(wp_strip_all_tags($raw), 40);
}

// Courses index link (adjust if needed)
$courses_page = get_page_by_path('courses');
$courses_index_url = $courses_page ? get_permalink($courses_page) : home_url('/curriculum/courses/');
$summary = [
  'Registration status' => svlti_course_status($post_id) === 'Open' ? svlti_course_status_label($post_id) : '',
  'Schedule' => svlti_field('course_schedule', $post_id),
  'Location' => svlti_field('course_location', $post_id),
  'Availability' => svlti_field('course_availability', $post_id),
  'Next intake' => $next_intake,
  'Places left' => ($places_left === '' || $places_left === null || $places_left === false) ? '' : (string) $places_left,
  'Level' => svlti_field('course_level', $post_id),
  'Class size' => svlti_field('course_quota', $post_id) ?: '',
  'Fees' => implode(' / ', array_filter([svlti_field('course_fees', $post_id), svlti_field('course_fee_riel', $post_id)])),
];
$quotes = svlti_lines(svlti_field('student_quotes', $post_id));
$tabs = [
  'about' => ['About', $content ? apply_filters('the_content', $content) : ''],
  'topics' => ['Course Topics', svlti_field('course_topics', $post_id)],
  'assessment' => ['Assessment', svlti_field('course_assessment_details', $post_id)],
  'resources' => ['Learning Resources', svlti_field('course_resources', $post_id)],
];
// A tab with nothing in it is left out.
$has_about = $content || svlti_field('course_outcomes', $post_id) || svlti_field('course_skills', $post_id);
$tabs = array_filter($tabs, static function ($tab, $id) use ($has_about, $assessment, $brochure_url) {
  return $tab[1] || ($id === 'about' && $has_about) || ($id === 'assessment' && $assessment) || ($id === 'resources' && $brochure_url);
}, ARRAY_FILTER_USE_BOTH);

// One entry per line in WP Admin becomes a bulleted list; a single line stays a paragraph.
$lines_html = static function ($text) {
  $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text))));
  if (count($lines) < 2) {
    return wpautop(esc_html((string) $text));
  }
  return '<ul class="list-disc pl-6 space-y-2"><li>' . implode('</li><li>', array_map('esc_html', $lines)) . '</li></ul>';
};
?>


<!-- wp:cover -->
<div class="wp-block-cover w-full min-h-[500px] relative<?php echo $cover_url ? '' : ' svlti-course-cover'; ?>"
      <?php if ($cover_url) : ?>style="background-image:url('<?php echo esc_url($cover_url); ?>'); background-size:cover; background-position:center;"<?php endif; ?>>

  <?php if ($cover_url) : ?>
  <span aria-hidden="true" class="wp-block-cover__background absolute inset-0 bg-black opacity-50"></span>
  <?php endif; ?>

  <!-- Back arrow -->
  <div class="wp-block-group absolute left-4 top-4 w-[22px] z-20">
    <a href="<?php echo esc_url($courses_index_url); ?>" class="svlti-back-link" aria-label="Back to courses">
      <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
        <path d="M8 15L1 8L8 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </a>
  </div>

  <div class="wp-block-cover__inner-container relative z-10">
    <div class="wp-block-group py-12 px-8 max-w-6xl mx-auto">

      <h1 class="wp-block-heading text-white text-5xl font-bold">
        <?php echo esc_html($post_title); ?>
      </h1>

      <?php if ($cert) : ?>
        <p class="text-white text-sm">
          ⭐ <strong><?php echo esc_html($cert); ?></strong>
        </p>
      <?php endif; ?>

      <?php if ($excerpt) : ?>
        <p class="text-white text-base mt-4 mb-6"><?php echo esc_html($excerpt); ?></p>
      <?php endif; ?>

      <?php if (array_filter($summary)) : ?>
        <dl class="text-white flex flex-wrap gap-6 mt-6">
          <?php foreach (array_filter($summary) as $label => $value) : ?>
            <div><dt><?php echo esc_html($label); ?></dt><dd><strong><?php echo esc_html($value); ?></strong></dd></div>
          <?php endforeach; ?>
        </dl>
      <?php endif; ?>

      <?php if ($prereq) : ?>
        <p class="text-white text-sm">
          <strong>Prerequisites:</strong> <?php echo esc_html($prereq); ?>
        </p>
      <?php endif; ?>

      <div class="wp-block-group flex flex-wrap gap-6 mt-6">
        <?php if ($duration) : ?>
          <p class="text-white text-sm">🕐 <strong><?php echo esc_html($duration); ?></strong></p>
        <?php endif; ?>

        <?php if ($learning_mode) : ?>
          <p class="text-white text-sm">🏫 <strong><?php echo esc_html($learning_mode); ?></strong></p>
        <?php endif; ?>

        <?php if ($assessment) : ?>
          <p class="text-white text-sm">📝 <strong><?php echo esc_html($assessment); ?></strong></p>
        <?php endif; ?>
      </div>

      <div class="wp-block-buttons flex gap-4 mt-8">

        <div class="wp-block-button">
          <?php svlti_course_render_enrol($post_id, 'wp-block-button__link svlti-btn svlti-btn--inverse'); ?>
        </div>

        <?php if ($brochure_url) : ?>
          <div class="wp-block-button">
            <a class="wp-block-button__link svlti-btn svlti-btn--inverse-outline"
                href="<?php echo esc_url($brochure_url); ?>" target="_blank" rel="noopener noreferrer">
              Download Brochure
            </a>
          </div>
        <?php endif; ?>

      </div>

    </div>
  </div>
</div>
<!-- /wp:cover -->

<section class="max-w-6xl mx-auto px-8 py-8" id="svlti-course-tabs" aria-label="Course information">
  <?php if (count($tabs) > 1) : // a single section needs no tabs ?>
  <div class="mb-6" data-tab-list hidden>
    <?php foreach ($tabs as $id => [$label, $body]) : ?>
      <button type="button" id="course-tab-<?php echo esc_attr($id); ?>" class="px-2 py-2 border-b-2"
        data-panel="course-panel-<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php foreach ($tabs as $id => [$label, $body]) : ?>
    <section class="p-6 mb-4 bg-gray-100 rounded-lg" id="course-panel-<?php echo esc_attr($id); ?>">
      <h2 class="text-xl font-bold mb-3"><?php echo esc_html($label); ?></h2>
      <?php if ($body) : ?>
        <?php echo $id === 'about' ? $body : $lines_html($body); // both escaped or filtered ?>
      <?php endif; ?>
      <?php if ($id === 'about') : ?>
        <?php foreach (['course_outcomes' => 'What You’ll Learn', 'course_skills' => 'Skills You’ll Gain'] as $field => $heading) :
          $value = svlti_field($field, $post_id);
          if (!$value) continue; ?>
          <h3 class="font-bold mt-4"><?php echo esc_html($heading); ?></h3>
          <?php echo $lines_html($value); // escapes every line ?>
        <?php endforeach; ?>
      <?php elseif ($id === 'assessment' && !$body && $assessment) : ?>
        <p><?php echo esc_html($assessment); ?></p>
      <?php elseif ($id === 'resources' && $brochure_url) : ?>
        <a href="<?php echo esc_url($brochure_url); ?>">Download brochure</a>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</section>

<?php if ($quotes) : ?>
<section class="svlti-quotes max-w-6xl mx-auto px-8 pb-8" aria-labelledby="svlti-quotes-title">
  <h2 id="svlti-quotes-title" class="text-xl font-bold mb-3">What past students say</h2>
  <div class="svlti-quotes__grid">
    <?php foreach ($quotes as $quote) : ?>
    <figure>
      <blockquote><p><?php echo esc_html($quote[0]); ?></p></blockquote>
      <?php if ($quote[1] !== '') : ?><figcaption><?php echo esc_html($quote[1]); ?></figcaption><?php endif; ?>
    </figure>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (svlti_course_enrol($post_id)['mode'] === 'form') : ?>
<section id="svlti-enrol" class="max-w-6xl mx-auto px-8 pb-12" aria-labelledby="svlti-enrol-title">
  <div class="svlti-enrol-card">
    <h2 id="svlti-enrol-title" class="text-header-normal text-dark-green mb-4">Enrol: <?php echo esc_html($post_title); ?></h2>
    <?php svlti_builtin_form('course'); ?>
    <?php echo svlti_form_help_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
  </div>
</section>
<?php endif; ?>
