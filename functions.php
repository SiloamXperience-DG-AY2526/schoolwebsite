<?php
require_once get_template_directory() . '/inc/courses.php';
require_once get_template_directory() . '/inc/hub.php';
require_once get_template_directory() . '/inc/site-setup.php';
require_once get_template_directory() . '/inc/svlti-settings.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/language.php';
require_once get_template_directory() . '/inc/performance.php';

// Register block pattern categories
function svlti_register_pattern_categories() {
    register_block_pattern_category(
        'internship',
        array( 'label' => __( 'Internship Cards', 'svlti' ) )
    );
}
add_action( 'init', 'svlti_register_pattern_categories' );

function svlti_setup() {
  add_theme_support('title-tag');
  add_theme_support('align-wide');
  add_theme_support('editor-styles');
  add_theme_support('block-template-parts');
  add_editor_style([
    'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap',
    'assets/css/main.css',
    'assets/css/custom.css',
    'assets/css/editor.css',
  ]);
}
add_action('after_setup_theme', 'svlti_setup');

// Block templates already render a title; Rank Math must not render a second one.
function svlti_avoid_duplicate_block_title() {
  if (false !== has_action('wp_head', '_block_template_render_title_tag')) {
    remove_action('rank_math/head', '_wp_render_title_tag', 1);
  }
}
add_action('wp_head', 'svlti_avoid_duplicate_block_title', 0);



function svlti_scripts() {
  // DM Sans is self-hosted (inline @font-face + preload in inc/performance.php).

  // Enqueue Tailwind and custom CSS on frontend
  wp_enqueue_style(
    'svlti-main',
    get_template_directory_uri() . '/assets/css/main.css',
    array(),
    filemtime(get_template_directory() . '/assets/css/main.css')
  );

  wp_enqueue_style(
    'custom-styles',
    get_template_directory_uri() . '/assets/css/custom.css',
    array(),
    filemtime(get_template_directory() . '/assets/css/custom.css')
  );

  // Header phone menu: tap-to-expand groups and Tab looping (see the file's header comment).
  wp_enqueue_script(
    'svlti-header-menu',
    get_template_directory_uri() . '/assets/js/header-menu.js',
    array(),
    filemtime(get_template_directory() . '/assets/js/header-menu.js'),
    array('in_footer' => true, 'strategy' => 'defer')
  );

  // Milestones page: styles and detail dialog script (only on the Milestones page)
  if (is_page('milestones')) {
    wp_enqueue_style(
      'svlti-milestones',
      get_template_directory_uri() . '/assets/css/milestones.css',
      array('svlti-main'),
      filemtime(get_template_directory() . '/assets/css/milestones.css')
    );
    wp_enqueue_script(
      'svlti-milestones',
      get_template_directory_uri() . '/assets/js/milestones.js',
      array(),
      filemtime(get_template_directory() . '/assets/js/milestones.js'),
      array('in_footer' => true, 'strategy' => 'defer')
    );
  }
}
add_action('wp_enqueue_scripts', 'svlti_scripts');

// Meet the Team profile modal: registered here, enqueued by patterns/people/meet-the-team-v2.php
function svlti_team_modal_script() {
  wp_register_script(
    'svlti-team-modal',
    get_template_directory_uri() . '/assets/js/team-modal.js',
    array(),
    filemtime(get_template_directory() . '/assets/js/team-modal.js'),
    array('in_footer' => true, 'strategy' => 'defer')
  );
}
add_action('wp_enqueue_scripts', 'svlti_team_modal_script');

// Milestones: end year cannot be earlier than start year
add_filter('acf/validate_value/name=end_year', function ($valid, $value, $field, $input_name) {
  if ($valid !== true || $value === '' || $value === null) {
    return $valid;
  }
  $start = isset($_POST['acf']['field_6988649504cee']) ? $_POST['acf']['field_6988649504cee'] : '';
  if ($start !== '' && (int) $value < (int) $start) {
    return 'End year cannot be earlier than the start year.';
  }
  return $valid;
}, 10, 4);

// Register default terms for all taxonomies
function svlti_seed_tax() {
  // Seed event-audience
  $tax = 'event-audience';
  if (taxonomy_exists($tax)) {
    $terms = [
      'All'      => 'all',
      'Parents'  => 'parents',
      'Students' => 'students',
    ];

    foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }

  // Seed course-pillar
  $tax = 'course-pillar';
  if (taxonomy_exists($tax)) {
    $terms = [
      'Computer'             => 'computer',
      'Empathy & Community'  => 'empathy-community',
      'English Competencies' => 'english-competencies',
      'Tourism & Hospitality'=> 'tourism-hospitality',
    ];

    foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }

  // Seed project-categories
  $tax = 'project-category';
  if (taxonomy_exists($tax)) {
    $terms = [
      'Teaching'             => 'teaching',
      'Training & Programmes'=> 'training-programmes',
      'Farming'              => 'farming',
      'Admin'                => 'admin',
      'Social Media'         => 'social-media',
    ];

    foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }

  // Job Function
  $tax = 'job-function';
  if (taxonomy_exists($tax)) {
    $terms = [
      'Accounting'                 => 'accounting',
      'Banks'                      => 'banks',
      'Chemicals'                  => 'chemicals',
      'Consulting'                 => 'consulting',
      'Distribution and Logistics' => 'distribution-and-logistics',
      'Education'                  => 'education',
    ];

  foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }

  // Job Type
  $tax = 'job-type';
  if (taxonomy_exists($tax)) {
    $terms = [
      'Part-time Intern'        => 'part-time-intern',
      'Full-time Intern'        => 'full-time-intern',
      'Fresh Graduate Jobs'     => 'fresh-graduate-jobs',
    ];

    foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }

  // Blog Categories 
  $tax = 'blog-category';
  if (taxonomy_exists($tax)) {
    $terms = [
      'Reflections'        => 'reflections',
      'Student Projects'   => 'student-projects',
      'Community Service'  => 'community-service',
      'Learning Journeys'  => 'learning-journeys',
    ];

    foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }
}
add_action('init', 'svlti_seed_tax');

