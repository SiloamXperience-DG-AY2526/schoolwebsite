<?php
/**
 * SVLTI site setup: admin tool that creates the PRD page structure, plus
 * 301 redirects from old URLs. Tools > SVLTI Site Setup.
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * The PRD sitemap, parents before children. path => definition.
 * 'template' is a block template slug from templates/. It is only applied when
 * the file exists and the page has no template yet. Pages with a matching
 * templates/page-{slug}.html (milestones, our-people, courses, internships)
 * are picked up by WordPress by slug, so they need no template set.
 * 'intro' (optional, hubs) is a one-line starter paragraph, editable as page content.
 * 'pattern' (optional) is a registered pattern used as starter content when the
 * page is first created.
 * 'excerpt' (optional) is the short text on the page's hub card; without it the card uses the start of the content.
 * An existing page that is still completely empty gets the starter content too; a page with any content is left alone.
 */
function svlti_setup_pages() {
  return array(
    'about'                       => array('title' => 'About Us', 'template' => 'hub', 'pattern' => 'svlti/content-about', 'excerpt' => 'Learn about our school, our mission and the people behind it.'),
    'about/our-story'             => array('title' => 'Our Story', 'pattern' => 'svlti/our-story', 'excerpt' => 'Where the school is today, and the communities we serve.'),
    'about/mission-vision-values' => array('title' => 'Mission, Vision & Values', 'pattern' => 'svlti/mission-vision-values', 'excerpt' => 'What we do, why we do it and the values we share.'),
    'about/milestones'            => array('title' => 'Milestones', 'excerpt' => 'How the school has taken shape since 2012.'),
    'about/our-people'            => array('title' => 'Our People', 'excerpt' => 'Meet the people behind the school.'),
    'get-involved'                => array('title' => 'Get Involved', 'template' => 'hub', 'intro' => 'There are many ways to support our students. Choose how you would like to help.'),
    'get-involved/donate'         => array('title' => 'Donate', 'pattern' => 'svlti/content-donate'),
    'get-involved/volunteer'      => array('title' => 'Volunteer', 'pattern' => 'svlti/content-volunteer'),
    'curriculum'                  => array('title' => 'Student Curriculum', 'template' => 'hub', 'intro' => 'Find out what our students learn, how we assess them and what it costs.'),
    'curriculum/courses'          => array('title' => 'Course Catalogue', 'excerpt' => 'Browse our vocational and life-skills courses.'),
    'curriculum/policies'         => array('title' => 'Policies', 'pattern' => 'svlti/content-policies', 'template' => 'how-we-work', 'excerpt' => 'The policies that guide the school.'),
    'curriculum/student-conduct'  => array('title' => 'Student Conduct', 'pattern' => 'svlti/content-conduct', 'template' => 'conduct', 'excerpt' => 'What we expect of students, and how to raise a concern.'),
    'curriculum/assessments'      => array('title' => 'Assessments', 'pattern' => 'svlti/content-assessments', 'template' => 'assessments', 'excerpt' => 'How you are tested, and how to earn your certificate.'),
    'curriculum/fees'             => array('title' => 'Fees', 'pattern' => 'svlti/content-fees', 'template' => 'fees', 'excerpt' => 'Course fees, and where to ask for help with them.'),
    'resources'                   => array('title' => 'Resources', 'template' => 'hub', 'intro' => 'Internships, events and news for students, families and partners.'),
    'resources/internships'       => array('title' => 'Internship Opportunities', 'intro' => 'SVLTI plans to work with companies in various industries to offer students training opportunities to practise their skills.'),
    'resources/events'            => array('title' => 'Events', 'pattern' => 'svlti/content-events', 'excerpt' => 'Upcoming events, and the programmes we run in the community.'),
    'resources/news'              => array('title' => 'News', 'template' => 'blog', 'excerpt' => 'Stories and updates from the school.'),
    'contact'                     => array('title' => 'Contact Us', 'template' => 'hub', 'intro' => 'Please fill in the form on General Inquiries if you have any questions, or want to volunteer or sponsor.'),
    'contact/general-inquiries'   => array('title' => 'General Inquiries', 'template' => 'contact', 'intro' => 'We usually reply within 2–3 business days.'),
    'contact/location'            => array('title' => 'Our Location', 'template' => 'find-us', 'excerpt' => 'Our address, a map and directions.'),
  );
}

/**
 * Old URL => new PRD path. Exact matches only (query strings are kept).
 * Edit this one array to add or change redirects. Use an empty string for the home page.
 */
function svlti_redirect_map() {
  return array(
    'how-we-work'               => 'curriculum/policies',
    'how-we-work/assessments'   => 'curriculum/assessments',
    'how-we-work/conduct'       => 'curriculum/student-conduct',
    'how-we-work/fees'          => 'curriculum/fees',
    'how-we-work/internship'    => 'resources/internships',
    'how-we-work/feedback'      => 'contact/general-inquiries',
    'how-we-work/feedback-form' => 'contact/general-inquiries',
    'courses'                   => 'curriculum/courses',
    'courses/jobs'              => 'resources/internships',
    'internships'               => 'resources/internships',
    'courses/internships'       => 'resources/internships',
    'internship-opportunities'  => 'resources/internships',
    'courses/internship-opportunities' => 'resources/internships',
    'events'                    => 'resources/events',
    'upcoming-events'           => 'resources/events',
    'news'                      => 'resources/news',
    'blog'                      => 'resources/news',
    'blogs'                     => 'resources/news',
    'blog/highlights'           => 'resources/news',
    'blog/announcements'        => 'resources/news',
    'blog/upcoming-events'      => 'resources/events',
    'find-us'                   => 'contact/location',
    'contact/find-us'           => 'contact/location',
    'meet-the-team'             => 'about/our-people',
    'people'                    => 'about/our-people',
    'join-us'                   => 'get-involved/volunteer',
    'people/join-us'            => 'get-involved/volunteer',
    'people/projects'           => 'get-involved/volunteer',
    'projects'                  => 'get-involved/volunteer',
    'home'                      => '',
  );
}

/**
 * Starter content for a page definition: its pattern, else its one-line intro, else ''.
 */
function svlti_setup_page_content($def) {
  if (!empty($def['pattern']) && class_exists('WP_Block_Patterns_Registry')) {
    $pattern = WP_Block_Patterns_Registry::get_instance()->get_registered($def['pattern']);
    if ($pattern && !empty($pattern['content'])) {
      return trim($pattern['content']);
    }
  }
  if (!empty($def['intro'])) {
    return "<!-- wp:paragraph {\"className\":\"svlti-hub-intro\"} -->
<p class=\"svlti-hub-intro\">" . esc_html($def['intro']) . "</p>
<!-- /wp:paragraph -->";
  }
  return '';
}

/**
 * Create or repair pages. Never overwrites content or an existing template.
 * Returns rows: path, status, template, id.
 */
function svlti_site_setup_run() {
  $rows = array();
  $theme_dir = get_template_directory();

  $order = 0;
  foreach (svlti_setup_pages() as $path => $def) {
    $order += 10; // sitemap order; hub cards sort by this
    $existing = get_page_by_path($path, OBJECT, 'page');
    $slug = basename($path);
    $parent_path = dirname($path);

    if ($existing) {
      $id = $existing->ID;
      $status = 'already existed';
      $content = trim($existing->post_content) === '' ? svlti_setup_page_content($def) : '';
      if ($content !== '') {
        wp_update_post(wp_slash(array('ID' => $id, 'post_content' => $content)));
        $status = 'already existed, text added (the page was empty)';
      }
    } else {
      $parent_id = 0;
      if ($parent_path !== '.') {
        $parent = get_page_by_path($parent_path, OBJECT, 'page');
        $parent_id = $parent ? $parent->ID : 0;
      }
      $content = svlti_setup_page_content($def);
      $id = wp_insert_post(wp_slash(array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => $def['title'],
        'post_name'    => $slug,
        'post_parent'  => $parent_id,
        'menu_order'   => $order,
        'post_content' => $content,
        'post_excerpt' => $def['excerpt'] ?? '',
      )), true);
      if (is_wp_error($id)) {
        $rows[] = array('path' => $path, 'status' => 'error: ' . $id->get_error_message(), 'template' => '', 'id' => 0);
        continue;
      }
      $status = 'created';
    }

    $template_note = '-';
    $current = get_post_meta($id, '_wp_page_template', true);
    if (file_exists($theme_dir . '/templates/page-' . $slug . '.html')) {
      $template_note = 'page-' . $slug . ' (automatic by slug)';
    } elseif (!empty($def['template']) && file_exists($theme_dir . '/templates/' . $def['template'] . '.html')) {
      if (!$current || $current === 'default') {
        update_post_meta($id, '_wp_page_template', $def['template']);
        $template_note = $def['template'] . ' (set)';
      } else {
        $template_note = $current . ' (kept, already set)';
      }
    } elseif ($current && $current !== 'default') {
      $template_note = $current . ' (kept)';
    }

    $rows[] = array('path' => $path, 'status' => $status, 'template' => $template_note, 'id' => $id);
  }

  flush_rewrite_rules(false);
  return $rows;
}

function svlti_site_setup_menu() {
  add_management_page(
    'SVLTI Site Setup',
    'SVLTI Site Setup',
    'manage_options',
    'svlti-site-setup',
    'svlti_site_setup_screen'
  );
}
add_action('admin_menu', 'svlti_site_setup_menu');

function svlti_site_setup_screen() {
  if (!current_user_can('manage_options')) {
    wp_die(esc_html__('You do not have permission to view this page.', 'svlti'));
  }

  $rows = null;
  if (isset($_POST['svlti_site_setup'])) {
    check_admin_referer('svlti_site_setup');
    $rows = svlti_site_setup_run();
    $content_rows = svlti_site_content_run();
  }

  echo '<div class="wrap"><h1>SVLTI Site Setup</h1>';
  echo '<p>Creates any missing pages in the site structure, with the right parent, URL and template. '
     . 'It is safe to run again: a page that already has text is never changed, and nothing is duplicated. '
     . 'It also adds SVLTI’s courses and milestones, once. Edit or delete them freely afterwards.</p>';
  echo '<form method="post">';
  wp_nonce_field('svlti_site_setup');
  echo '<p><button type="submit" name="svlti_site_setup" value="1" class="button button-primary">Create pages and add content</button></p></form>';

  if ($rows !== null) {
    echo '<h2>Results</h2><table class="widefat striped" style="max-width:900px"><thead><tr>'
       . '<th>Page URL</th><th>Result</th><th>Template</th></tr></thead><tbody>';
    foreach ($rows as $row) {
      $url = $row['id'] ? get_permalink($row['id']) : '';
      echo '<tr><td>' . ($url ? '<a href="' . esc_url($url) . '">/' . esc_html($row['path']) . '</a>' : '/' . esc_html($row['path'])) . '</td>'
         . '<td>' . esc_html($row['status']) . '</td><td>' . esc_html($row['template']) . '</td></tr>';
    }
    echo '</tbody></table>';

    echo '<h2>Courses and milestones</h2><table class="widefat striped" style="max-width:900px"><thead><tr>'
       . '<th>Item</th><th>Result</th></tr></thead><tbody>';
    foreach ($content_rows as $row) {
      $edit = $row['id'] ? get_edit_post_link($row['id']) : '';
      echo '<tr><td>' . ($edit ? '<a href="' . esc_url($edit) . '">' . esc_html($row['item']) . '</a>' : esc_html($row['item'])) . '</td>'
         . '<td>' . esc_html($row['status']) . '</td></tr>';
    }
    echo '</tbody></table>';
  }
  echo '</div>';
}

/** 301 old URLs to the new structure. */
function svlti_old_url_redirects() {
  $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper(sanitize_key(wp_unslash($_SERVER['REQUEST_METHOD']))) : 'GET';
  if (is_admin() || is_feed() || !in_array($method, array('GET', 'HEAD'), true)) {
    return;
  }

  $request = wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '');
  $path = isset($request['path']) ? rawurldecode($request['path']) : '';
  $base = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
  $path = trim($path, '/');
  if ($base !== '' && strpos($path . '/', $base . '/') === 0) {
    $path = trim(substr($path, strlen($base)), '/');
  }
  $path = strtolower($path);

  $map = svlti_redirect_map();
  $sitemap = svlti_setup_pages();
  // Never redirect a path that is itself a PRD page.
  if (!isset($map[$path]) || isset($sitemap[$path])) {
    return;
  }

  $target = $map[$path];
  // Only redirect when the destination exists, so a half set-up site never redirects into a 404.
  if ($target !== '' && !get_page_by_path($target, OBJECT, 'page')) {
    return;
  }

  $url = home_url('/' . ($target === '' ? '' : trailingslashit($target)));
  if (!empty($request['query'])) {
    $url .= '?' . $request['query'];
  }
  wp_safe_redirect($url, 301);
  exit;
}
add_action('template_redirect', 'svlti_old_url_redirects', 1);
