<?php
/**
 * SVLTI theme bootstrap. Loads the helpers in inc/ (plugin fallbacks, security, courses,
 * hub pages, site setup, settings, SEO, performance, language switcher), enqueues the
 * theme CSS and scripts in assets/, registers the feature scripts patterns ask for, and
 * holds theme-wide helpers (ACF validation, default taxonomy terms, the accordion
 * and kses helpers). Content and layout live in templates/, parts/ and patterns/.
 */

defined('ABSPATH') || exit;

require_once get_template_directory() . '/inc/plugins.php';
require_once get_template_directory() . '/inc/security.php';
require_once get_template_directory() . '/inc/courses.php';
require_once get_template_directory() . '/inc/hub.php';
require_once get_template_directory() . '/inc/site-setup.php';
require_once get_template_directory() . '/inc/site-content.php';
require_once get_template_directory() . '/inc/page-text.php';
require_once get_template_directory() . '/inc/roles.php';
require_once get_template_directory() . '/inc/forms.php';
require_once get_template_directory() . '/inc/submissions.php';
require_once get_template_directory() . '/inc/svlti-settings.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/schema.php';
require_once get_template_directory() . '/inc/privacy.php';
require_once get_template_directory() . '/inc/language.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/motion.php';
require_once get_template_directory() . '/inc/navigation.php';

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
    'assets/css/components.css',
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



/**
 * <name>.min.css (built by `npm run build`) when it was built from the current <name>.css,
 * otherwise <name>.css itself, so an edit without a rebuild is never hidden by a stale file.
 * Used for custom.css and components.css.
 */
function svlti_custom_css_file($name = 'custom') {
  $dir = get_template_directory() . '/assets/css/';
  if (is_file($dir . $name . '.min.css')) {
    $head = (string) file_get_contents($dir . $name . '.min.css', false, null, 0, 64);
    $hash = md5(str_replace("\r", '', (string) file_get_contents($dir . $name . '.css')));
    if (strpos($head, 'source-md5:' . $hash) !== false) {
      return $name . '.min.css';
    }
  }
  return $name . '.css';
}

function svlti_scripts() {
  // DM Sans is self-hosted (inline @font-face + preload in inc/performance.php).

  // Enqueue Tailwind and custom CSS on frontend
  wp_enqueue_style(
    'svlti-main',
    get_template_directory_uri() . '/assets/css/main.css',
    array(),
    filemtime(get_template_directory() . '/assets/css/main.css')
  );

  $custom = svlti_custom_css_file();
  wp_enqueue_style(
    'custom-styles',
    get_template_directory_uri() . '/assets/css/' . $custom,
    array(),
    filemtime(get_template_directory() . '/assets/css/' . $custom)
  );

  // Design tokens and the button system (D01). After custom.css so it wins at equal specificity.
  $components = svlti_custom_css_file('components');
  wp_enqueue_style(
    'svlti-components',
    get_template_directory_uri() . '/assets/css/' . $components,
    array('custom-styles'),
    filemtime(get_template_directory() . '/assets/css/' . $components)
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

/**
 * Feature scripts in assets/js/, registered once (deferred, versioned by file time).
 * Patterns enqueue the handle they need with wp_enqueue_script(), so a script only
 * loads on pages that show its feature. Block templates (.html) can't, so a script
 * a template needs would be enqueued here by page.
 */
function svlti_feature_scripts() {
  $scripts = array(
    'svlti-filter-dropdown' => 'filter-dropdown.js', // patterns/courses/courses-grid.php
    'svlti-course-tabs'     => 'course-tabs.js',     // patterns/courses/course.php
    'svlti-lazy-embed'      => 'lazy-embed.js',      // svlti_render_form() / svlti_render_map()
  );
  foreach ($scripts as $handle => $file) {
    wp_register_script(
      $handle,
      get_template_directory_uri() . '/assets/js/' . $file,
      array(),
      filemtime(get_template_directory() . '/assets/js/' . $file),
      array('in_footer' => true, 'strategy' => 'defer')
    );
  }
}
add_action('wp_enqueue_scripts', 'svlti_feature_scripts');

// Milestones: end year cannot be earlier than start year
add_filter('acf/validate_value/name=end_year', function ($valid, $value, $field, $input_name) {
  if ($valid !== true || $value === '' || $value === null) {
    return $valid;
  }
  // ACF verifies its own nonce before validating; here we only read the start year posted with it.
  $start = '';
  // phpcs:ignore WordPress.Security.NonceVerification.Missing
  if (isset($_POST['acf']['field_6988649504cee']) && is_scalar($_POST['acf']['field_6988649504cee'])) {
    // phpcs:ignore WordPress.Security.NonceVerification.Missing
    $start = sanitize_text_field(wp_unslash($_POST['acf']['field_6988649504cee']));
  }
  if (is_numeric($start) && is_numeric($value) && (int) $value < (int) $start) {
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
      'Student Stories'    => 'student-stories',
      'Building Progress'  => 'building-progress',
      'Events'             => 'events',
      'Graduations'        => 'graduations',
      'Reports'            => 'reports',
    ];

    foreach ($terms as $name => $slug) {
      if (!term_exists($slug, $tax)) {
        wp_insert_term($name, $tax, ['slug' => $slug]);
      }
    }
  }
}
add_action('init', 'svlti_seed_tax');


// Accordion script (Policies, Conduct, Assessments, Fees): registered here and enqueued by
// svlti_accordion() / svlti_accordion_search(), so other pages do not download it.
function svlti_accordion_script() {
  wp_register_script(
    'svlti-accordion',
    get_template_directory_uri() . '/assets/js/accordion.js',
    array(),
    filemtime(get_template_directory() . '/assets/js/accordion.js'),
    array('in_footer' => true, 'strategy' => 'defer')
  );
}
add_action('wp_enqueue_scripts', 'svlti_accordion_script');

/**
 * Print an accessible accordion.
 *
 * @param array  $items         List of [title, body]. Body may contain basic HTML.
 * @param string $id            Unique id for this accordion on the page.
 * @param int    $heading_level Heading level wrapping each toggle button.
 */
function svlti_accordion(array $items, string $id, int $heading_level = 3) {
  wp_enqueue_script('svlti-accordion');
  $h = max(2, min(6, $heading_level));
  echo '<div class="svlti-acc" id="' . esc_attr($id) . '" data-svlti-accordion>';
  foreach (array_values($items) as $i => $item) {
    [$title, $body] = $item;
    $item_id = $id . '-' . ($i + 1);
    echo '<div class="svlti-acc__item" data-svlti-acc-item>';
    printf(
      '<h%1$d class="svlti-acc__heading"><button type="button" class="svlti-acc__toggle" id="%2$s-button" aria-expanded="false" aria-controls="%2$s-panel"><span>%3$s</span>'
      . '<svg class="svlti-acc__icon" aria-hidden="true" focusable="false" width="28" height="28" viewBox="0 0 36 36"><path d="M18 23.1L9 14.1L11.1 12L18 18.9L24.9 12L27 14.1L18 23.1Z" fill="currentColor"/></svg>'
      . '</button></h%1$d>',
      $h,
      esc_attr($item_id),
      esc_html($title)
    );
    printf(
      '<div class="svlti-acc__panel" id="%1$s-panel" role="region" aria-labelledby="%1$s-button" hidden>%2$s</div>',
      esc_attr($item_id),
      wp_kses_post(wpautop($body))
    );
    echo '</div>';
  }
  echo '</div>';
}

/**
 * Print a search box that filters the accordion with the given id.
 */
function svlti_accordion_search(string $target_id, string $label) {
  wp_enqueue_script('svlti-accordion');
  printf(
    '<div class="svlti-acc-search"><label for="%1$s-search">%2$s</label>'
    . '<input type="search" id="%1$s-search" data-svlti-acc-search="%1$s" autocomplete="off" />'
    . '<p class="svlti-acc-search__status" id="%1$s-status" role="status" aria-live="polite"></p></div>',
    esc_attr($target_id),
    esc_html($label)
  );
}

/**
 * Allowed tags for image HTML built by WordPress (get_the_post_thumbnail, wp_get_attachment_image).
 * wp_kses_post() drops srcset/sizes/fetchpriority, so pre-built image strings go through this list instead.
 */
function svlti_kses_image_tags() {
  return array(
    'img' => array(
      'src' => true, 'srcset' => true, 'sizes' => true, 'alt' => true, 'class' => true, 'id' => true,
      'width' => true, 'height' => true, 'loading' => true, 'decoding' => true, 'fetchpriority' => true,
      'style' => true, 'title' => true,
    ),
  );
}

/** Echo-safe image HTML: strips anything that is not a plain <img>. */
function svlti_kses_image($html) {
  return wp_kses((string) $html, svlti_kses_image_tags());
}

/**
 * Card picture stand-in for a post with no featured image yet: the first letter of its title set
 * large on the brand green, like a sign on a classroom door. Decorative (the title is the heading).
 */
function svlti_card_placeholder($title = "") {
  $letter = function_exists("mb_substr") ? mb_substr(trim((string) $title), 0, 1) : substr(trim((string) $title), 0, 1);
  $letter = function_exists("mb_strtoupper") ? mb_strtoupper($letter) : strtoupper($letter);
  return "<div class=\"svlti-card__placeholder\" aria-hidden=\"true\"><span class=\"svlti-card__letter\">" . esc_html($letter) . "</span></div>";
}

/**
 * Allowed tags for pre-built modal markup (team profiles, milestones): the post allowlist plus <dialog>
 * and the data-* / aria-* attributes on buttons that the modal scripts use.
 */
function svlti_kses_dialog_tags() {
  $tags = wp_kses_allowed_html('post');
  $tags['dialog'] = array('id' => true, 'class' => true, 'aria-labelledby' => true, 'aria-label' => true);
  $tags['button'] = array_merge(isset($tags['button']) ? $tags['button'] : array(), array(
    'type' => true, 'class' => true, 'id' => true, 'disabled' => true, 'aria-label' => true, 'aria-haspopup' => true,
    'data-team-close' => true, 'data-ms-close' => true, 'data-ms-go' => true, 'data-ms-open' => true,
  ));
  $tags['img'] = array_merge(isset($tags['img']) ? $tags['img'] : array(), svlti_kses_image_tags()['img']);
  return $tags;
}

/**
 * Friendly empty state for a listing: one sentence and (when a URL is given) one link, so a listing
 * never leaves a blank area. Everything is escaped here.
 *
 * @param string $message    Sentence shown to visitors.
 * @param string $link_url   Where the link goes ('' = no link).
 * @param string $link_label Link text.
 * @param string $class      Extra classes (e.g. a grid column span).
 */
function svlti_empty_state($message, $link_url = '', $link_label = '', $class = '') {
  $html = '<div class="svlti-empty-state ' . esc_attr($class) . '">'
    . '<p class="svlti-empty-state__text">' . esc_html($message) . '</p>';
  if ($link_url !== '' && $link_label !== '') {
    $html .= '<p class="svlti-empty-state__action"><a class="svlti-empty-state__link" href="' . esc_url($link_url) . '">' . esc_html($link_label) . '</a></p>';
  }
  return $html . '</div>';
}

/** Terms worth showing to visitors: drops WP_Error and any "Uncategorized" placeholder term. */
function svlti_visible_terms($terms) {
  if (!is_array($terms)) {
    return array();
  }
  return array_values(array_filter($terms, static function ($term) {
    return $term instanceof WP_Term && $term->slug !== 'uncategorized' && strtolower(trim($term->name)) !== 'uncategorized';
  }));
}

/** Permalink of a published page by path (e.g. 'contact/general-inquiries'), or '' if there is none. */
function svlti_page_url($path) {
  $page = get_page_by_path($path);
  return ($page && $page->post_status === 'publish') ? (string) get_permalink($page) : '';
}

/** Allowed tags for the small inline SVG icons the theme builds itself. */
function svlti_kses_svg_tags() {
  return array(
    'svg'    => array('class' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'width' => true, 'height' => true, 'xmlns' => true, 'aria-hidden' => true, 'focusable' => true, 'role' => true),
    'path'   => array('d' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true),
    'circle' => array('cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true),
    'rect'   => array('x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'fill' => true, 'stroke' => true),
  );
}
