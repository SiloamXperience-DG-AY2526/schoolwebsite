<?php
/**
 * Hub pages (About, Get Involved, Student Curriculum, Resources, Contact).
 * templates/hub.html and patterns/page/hub-links.php use these shortcodes:
 *   [svlti_hub_cards]  a card for each published child of the current page
 *   [svlti_hub_extras] page-specific blocks: Donate/Volunteer buttons on Get Involved,
 *                      address and phone (SVLTI Settings) on Contact
 */

if (!defined('ABSPATH')) {
  exit;
}

// A hub card's one-line description is the child page's Excerpt.
function svlti_hub_support() {
  add_post_type_support('page', 'excerpt');
  add_theme_support('post-thumbnails', array('post', 'page'));
}
add_action('init', 'svlti_hub_support');

function svlti_hub_description($page) {
  $text = has_excerpt($page) ? $page->post_excerpt : wp_strip_all_tags(strip_shortcodes(excerpt_remove_blocks($page->post_content)));
  $text = trim(preg_replace('/\s+/', ' ', $text));
  return $text === '' ? '' : wp_trim_words($text, 24, '…');
}

function svlti_hub_cards_shortcode() {
  $parent = get_queried_object_id();
  if (!$parent) {
    return '';
  }
  $children = get_pages(array(
    'parent'      => $parent,
    'post_status' => 'publish',
    'sort_column' => 'menu_order,post_title',
  ));
  $page = get_post($parent);
  // On Get Involved, Donate and Volunteer are already the two big buttons above.
  if ($page && $page->post_name === 'get-involved') {
    $children = array_filter($children, static function ($child) {
      return !in_array($child->post_name, array('donate', 'volunteer'), true);
    });
  }
  if (!$children) {
    return '';
  }
  $html = '<ul class="svlti-hub-links" data-reveal-stagger>';
  foreach ($children as $child) {
    $desc = svlti_hub_description($child);
    $html .= '<li class="svlti-hub-card"><a class="svlti-hub-card__link" href="' . esc_url(get_permalink($child)) . '">'
      . '<span class="svlti-hub-card__title">' . esc_html(get_the_title($child)) . '</span>'
      . ($desc !== '' ? '<span class="svlti-hub-card__desc">' . esc_html($desc) . '</span>' : '')
      . '</a></li>';
  }
  return $html . '</ul>';
}
add_shortcode('svlti_hub_cards', 'svlti_hub_cards_shortcode');

/**
 * [svlti_main_hubs]: the site's top-level section pages (the hubs set up by Tools > Site Setup) as
 * hub cards. Used on the 404 and empty search pages. Only published pages appear.
 */
function svlti_main_hubs_shortcode() {
  $paths = array();
  if (function_exists('svlti_setup_pages')) {
    foreach (svlti_setup_pages() as $path => $def) {
      if (isset($def['template']) && $def['template'] === 'hub' && strpos($path, '/') === false) {
        $paths[] = $path;
      }
    }
  }
  $paths = apply_filters('svlti_main_hub_paths', $paths);
  $html = '';
  foreach ($paths as $path) {
    $page = get_page_by_path($path);
    if (!$page || $page->post_status !== 'publish') {
      continue;
    }
    $desc = svlti_hub_description($page);
    $html .= '<li class="svlti-hub-card"><a class="svlti-hub-card__link" href="' . esc_url(get_permalink($page)) . '">'
      . '<span class="svlti-hub-card__title">' . esc_html(get_the_title($page)) . '</span>'
      . ($desc !== '' ? '<span class="svlti-hub-card__desc">' . esc_html($desc) . '</span>' : '')
      . '</a></li>';
  }
  return $html === '' ? '' : '<ul class="svlti-hub-links" data-reveal-stagger>' . $html . '</ul>';
}
add_shortcode('svlti_main_hubs', 'svlti_main_hubs_shortcode');

function svlti_hub_extras_shortcode() {
  $page = get_queried_object();
  if (!$page instanceof WP_Post) {
    return '';
  }
  $slug = $page->post_name;
  $html = '';

  if ($slug === 'get-involved') {
    $ctas = array(
      'donate'    => array('Donate', 'Support the students and programmes at SVLTI.', 'is-donate'),
      'volunteer' => array('Volunteer', 'Give your time and skills to the school.', 'is-volunteer'),
    );
    $items = '';
    foreach ($ctas as $child_slug => $cta) {
      $target = get_page_by_path($page->post_name . '/' . $child_slug);
      if (!$target || $target->post_status !== 'publish') {
        continue;
      }
      $items .= '<li class="svlti-hub-cta ' . esc_attr($cta[2]) . '"><span class="svlti-hub-cta__text">' . esc_html($cta[1]) . '</span>'
        . '<a class="svlti-hub-cta__button svlti-btn svlti-btn--inverse" href="' . esc_url(get_permalink($target)) . '">' . esc_html($cta[0]) . '</a></li>';
    }
    if ($items !== '') {
      $html .= '<ul class="svlti-hub-ctas">' . $items . '</ul>';
    }
  }

  if ($slug === 'contact' && function_exists('svlti_setting')) {
    $address = trim((string) svlti_setting('contact_address'));
    $phone = trim((string) svlti_setting('contact_phone'));
    $rows = '';
    if ($address !== '') {
      $rows .= '<div><dt>Address</dt><dd>' . nl2br(esc_html($address)) . '</dd></div>';
    }
    if ($phone !== '') {
      $tel = preg_replace('/[^0-9+]/', '', $phone);
      $rows .= '<div><dt>Phone</dt><dd>' . ($tel !== '' ? '<a href="tel:' . esc_attr($tel) . '">' . esc_html($phone) . '</a>' : esc_html($phone)) . '</dd></div>';
    }
    if ($rows !== '') {
      $html .= '<dl class="svlti-hub-contact">' . $rows . '</dl>';
    }
  }

  return $html;
}
add_shortcode('svlti_hub_extras', 'svlti_hub_extras_shortcode');
