<?php
/**
 * SVLTI's own content (document received December 2026) for courses and milestones.
 * Tools > SVLTI Site Setup adds it once. After that WP Admin is the place to edit it.
 *
 * Nothing here overwrites staff work: each item is added one time only, is skipped when a post with
 * the same title exists, and does not come back if staff delete it. Page copy lives in patterns/content/.
 */

if (!defined('ABSPATH')) {
  exit;
}

const SVLTI_CONTENT_OPTION = 'svlti_content_added';

/** Block markup: paragraphs from a list of strings (may contain basic HTML). */
function svlti_content_paragraphs(array $texts): string
{
  $out = '';
  foreach ($texts as $text) {
    $out .= "<!-- wp:paragraph -->\n<p>" . wp_kses_post($text) . "</p>\n<!-- /wp:paragraph -->\n\n";
  }
  return $out;
}

/** Block markup: a heading. */
function svlti_content_heading(string $text): string
{
  return "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . esc_html($text) . "</h3>\n<!-- /wp:heading -->\n\n";
}

/** Block markup: a bulleted list. */
function svlti_content_list(array $items): string
{
  $out = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
  foreach ($items as $item) {
    $out .= "<!-- wp:list-item -->\n<li>" . wp_kses_post($item) . "</li>\n<!-- /wp:list-item -->";
  }
  return $out . "</ul>\n<!-- /wp:list -->\n\n";
}

/**
 * Courses. 'publish' => false keeps a course as a draft until SVLTI supplies its details.
 * Not supplied yet, so left empty: length, level, start date, fees, mode, quota, student quotes.
 */
function svlti_content_courses(): array
{
  $planned = 'Planned to start in 2027';
  return array(
    'english' => array(
      'title'   => 'English',
      'pillar'  => 'english-competencies',
      'fields'  => array(
        'excerpt'         => 'Speak, read and write the English you need at work.',
        'course_location' => 'Kampong Thom, Cambodia',
      ),
      'content' => svlti_content_paragraphs(array(
        'SVLTI offers an English course in Kampong Thom, Cambodia. It is for young people and women who want jobs in hotels, restaurants, tourism or offices. You will learn to speak, read and write the English you need at work.',
        'This course is for you if you want to improve your English. It is also for you if you want to learn English for work.',
      ))
        . svlti_content_heading('How you learn: practice, not only theory')
        . svlti_content_paragraphs(array('You practise English in real work situations. You will do role-play (acting out real work situations) and group work in the training room. You will also learn on the job.')),
    ),
    'computer-literacy' => array(
      'title'   => 'Computer Literacy',
      'pillar'  => 'computer',
      'fields'  => array(
        'excerpt'         => 'Use a computer, write documents, make spreadsheets and use the internet safely.',
        'course_location' => 'Kampong Thom, Cambodia',
        'course_outcomes' => implode("\n", array(
          'Use a computer, keyboard and mouse',
          'Type in English and Khmer',
          'Save, find and organise files',
          'Write letters and CVs in Word',
          'Build lists, tables and totals in Excel',
          'Make presentation slides in PowerPoint',
          'Send emails and search the internet safely',
          'Use simple digital tools for work, such as forms and receipts',
        )),
      ),
      'content' => svlti_content_paragraphs(array(
        'Computer literacy skills help in offices, shops, hotels, tour companies and small businesses. SVLTI offers computer literacy training in Kampong Thom, Cambodia. It is for young people and women from Baray District and nearby villages who want computer skills for work.',
        'This course equips you with essential computer skills for work in an office, a shop or a hotel.',
      ))
        . svlti_content_heading('How you learn')
        . svlti_content_paragraphs(array('You learn the basic theory, and practise by doing real tasks at the computer.')),
    ),
    'hospitality-and-tourism' => array(
      'title'   => 'Hospitality and Tourism',
      'pillar'  => 'tourism-hospitality',
      'fields'  => array(
        'excerpt'             => 'Train for jobs in hotels, restaurants and tour companies.',
        'course_location'     => 'Kampong Thom, Cambodia',
        'course_availability' => $planned,
        'course_topics'       => implode("\n", array(
          'Front-of-house and concierge operations',
          'Food and beverage (F&B) and mixology',
          'Event management and digital innovation',
        )),
      ),
      'content' => svlti_content_paragraphs(array(
        'SVLTI will offer hospitality and tourism training in Kampong Thom, Cambodia. Hospitality means work in hotels, guesthouses and restaurants. The course is for young people and women who want jobs in hotels, restaurants and tour companies. You will train in our own guesthouse and cafeteria. You will practise with real guests and real orders.',
        'This course is for young people and women from Baray District and nearby villages. It is for you if you want to work with guests, food or visitors.',
      ))
        . svlti_content_heading('Our learning labs')
        . svlti_content_paragraphs(array('You will train in four planned learning labs:'))
        . svlti_content_list(array(
          '<strong>Guesthouse:</strong> front desk, housekeeping and guest service',
          '<strong>Cafeteria:</strong> food and beverage service and food safety',
          '<strong>Multipurpose hall:</strong> event set-up and service practice',
          '<strong>Retail space:</strong> customer service and cash handling',
        )),
    ),
    'character-development-and-foundational-skills' => array(
      'title'   => 'Character Development and Foundational Skills',
      'publish' => false,
      'fields'  => array('course_availability' => $planned),
      'content' => '',
    ),
    'food-and-beverage-preparation' => array(
      'title'   => 'Food and Beverage Preparation',
      'publish' => false,
      'fields'  => array(
        'excerpt'             => 'Technical culinary abilities, safety compliance and operational organisation.',
        'course_availability' => $planned,
      ),
      'content' => svlti_content_paragraphs(array('The essential skills needed for food and beverage preparation combine technical culinary abilities, safety compliance and operational organisation.')),
    ),
    'beauty-and-personal-wellness' => array(
      'title'   => 'Beauty and Personal Wellness',
      'publish' => false,
      'fields'  => array(
        'excerpt'             => 'Build skills for beauty and wellness work.',
        'course_availability' => $planned,
      ),
      'content' => svlti_content_paragraphs(array('Build skills for beauty and wellness work.')),
    ),
    'business-and-retail' => array(
      'title'   => 'Business and Retail',
      'publish' => false,
      'fields'  => array(
        'excerpt'             => 'Customer service, selling and shop skills, as well as omnichannel storefront and e-commerce operations.',
        'course_availability' => $planned,
      ),
      'content' => svlti_content_paragraphs(array('Customer service, selling and shop skills, as well as omnichannel storefront and e-commerce operations.')),
    ),
  );
}

/** Milestones from SVLTI's "Timeline and milestones" slide. 'photo' is a file in assets/images/milestones/. */
function svlti_content_milestones(): array
{
  return array(
    'land-acquisition'   => array('title' => 'Started land acquisition', 'period' => '2012–2014', 'start' => 2012, 'end' => 2014, 'photo' => 'land.jpg', 'alt' => 'Green rice field beside trees'),
    'land-levelled'      => array('title' => 'Soil topped up to level the land', 'period' => '2016', 'start' => 2016, 'end' => 2016, 'photo' => 'levelling.jpg', 'alt' => 'Two vehicles levelling bare soil on the site'),
    'boundary-wall'      => array('title' => 'Boundary wall and gate built', 'period' => '2018', 'start' => 2018, 'end' => 2018, 'photo' => 'boundary-wall.jpg', 'alt' => 'Open grass field with a long boundary wall behind it'),
    'interim-office'     => array('title' => 'Interim office and guard house built', 'period' => '2019', 'start' => 2019, 'end' => 2019, 'photo' => 'interim-office.jpg', 'alt' => 'Small white single-storey building'),
    'covid'              => array('title' => 'Covid', 'period' => '2020–2023', 'start' => 2020, 'end' => 2023, 'status' => 'disruption'),
    'training-facility'  => array('title' => 'Training, storage and food project facility', 'period' => '2024', 'start' => 2024, 'end' => 2024, 'photo' => 'training-facility.jpg', 'alt' => 'Two-level facility made from shipping containers with a covered deck'),
    'building-permits'   => array('title' => 'Acquire all building permits', 'period' => '2025', 'start' => 2025, 'end' => '', 'status' => 'in_progress', 'photo' => 'school-design.jpg', 'alt' => 'Artist’s impression of the white school buildings'),
  );
}

/** Save ACF values by field key (so ACF links value and field), or as plain meta when ACF is off. */
function svlti_content_save_fields(int $post_id, string $group, array $values): void
{
  $keys = array();
  if (function_exists('acf_get_fields') && function_exists('update_field')) {
    foreach ((array) acf_get_fields($group) as $field) {
      if (is_array($field) && !empty($field['name'])) {
        $keys[$field['name']] = $field['key'];
      }
    }
  }
  foreach ($values as $name => $value) {
    if (isset($keys[$name])) {
      update_field($keys[$name], $value, $post_id);
    } else {
      update_post_meta($post_id, $name, wp_slash($value));
    }
  }
}

/** Copy a theme photo into the Media Library and make it the post's featured image. */
function svlti_content_attach_photo(int $post_id, string $file, string $alt): void
{
  $source = get_template_directory() . '/assets/images/milestones/' . basename($file);
  if (!is_readable($source)) {
    return;
  }
  require_once ABSPATH . 'wp-admin/includes/file.php';
  require_once ABSPATH . 'wp-admin/includes/media.php';
  require_once ABSPATH . 'wp-admin/includes/image.php';
  $tmp = wp_tempnam($file);
  if (!$tmp || !copy($source, $tmp)) {
    return;
  }
  $id = media_handle_sideload(array('name' => 'svlti-milestone-' . basename($file), 'tmp_name' => $tmp), $post_id, get_the_title($post_id));
  if (is_wp_error($id)) {
    wp_delete_file($tmp);
    return;
  }
  update_post_meta($id, '_wp_attachment_image_alt', $alt);
  set_post_thumbnail($post_id, $id);
}

/** True when a post of this type already has this slug or title, in any status (bin included). */
function svlti_content_exists(string $type, string $slug, string $title): bool
{
  if (get_page_by_path($slug, OBJECT, $type)) {
    return true;
  }
  return (bool) get_posts(array(
    'post_type'   => $type,
    'title'       => $title,
    'post_status' => array('publish', 'draft', 'pending', 'private', 'future', 'trash'),
    'numberposts' => 1,
    'fields'      => 'ids',
  ));
}

/** Add the courses and milestones that have never been added. Returns rows: item, status, id. */
function svlti_site_content_run(): array
{
  $done = get_option(SVLTI_CONTENT_OPTION, array());
  $done = is_array($done) ? $done : array();
  $rows = array();

  $add = static function (string $type, string $slug, array $item, string $status, string $content, callable $after) use (&$done, &$rows) {
    $key   = $type . ':' . $slug;
    $label = ('course' === $type ? 'Course: ' : 'Milestone: ') . $item['title'];
    if (in_array($key, $done, true) || svlti_content_exists($type, $slug, $item['title'])) {
      $rows[] = array('item' => $label, 'status' => 'already added', 'id' => 0);
      return;
    }
    $id = wp_insert_post(wp_slash(array(
      'post_type'    => $type,
      'post_status'  => $status,
      'post_title'   => $item['title'],
      'post_name'    => $slug,
      'post_content' => $content,
      'menu_order'   => count($rows), // keeps the order of the lists above
    )), true);
    if (is_wp_error($id)) {
      $rows[] = array('item' => $label, 'status' => 'error: ' . $id->get_error_message(), 'id' => 0);
      return;
    }
    $after($id);
    $done[] = $key;
    $rows[] = array('item' => $label, 'status' => 'publish' === $status ? 'added' : 'added as a draft (details still needed)', 'id' => $id);
  };

  if (post_type_exists('course')) {
    foreach (svlti_content_courses() as $slug => $course) {
      $add('course', $slug, $course, false === ($course['publish'] ?? true) ? 'draft' : 'publish', $course['content'], static function (int $id) use ($course) {
        // No registration dates or forms supplied yet, so never show "Registration open".
        svlti_content_save_fields($id, 'group_69412690d6bd9', array('course_title' => $course['title'], 'registration_status' => 'Coming soon') + $course['fields']);
        if (!empty($course['pillar']) && taxonomy_exists('course-pillar')) {
          wp_set_object_terms($id, $course['pillar'], 'course-pillar');
        }
      });
    }
  }

  if (post_type_exists('milestone')) {
    foreach (svlti_content_milestones() as $slug => $m) {
      $add('milestone', $slug, $m, 'publish', '', static function (int $id) use ($m) {
        svlti_content_save_fields($id, 'group_bfc3bf345941d', array(
          'period_label' => $m['period'],
          'start_year'   => $m['start'],
          'end_year'     => $m['end'],
          'status'       => $m['status'] ?? 'completed',
        ));
        if (!empty($m['photo'])) {
          svlti_content_attach_photo($id, $m['photo'], $m['alt']);
        }
      });
    }
  }

  update_option(SVLTI_CONTENT_OPTION, $done, false);
  return $rows;
}
