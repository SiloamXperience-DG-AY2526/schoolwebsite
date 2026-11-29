<?php
/**
 * Navigation: marks the current page in menus (D03).
 *
 * The header and footer menus use custom links ("/about/our-story"), which core never marks as
 * current. This adds aria-current="page" and the current-menu-item class to a link whose path
 * matches the requested path, and current-menu-ancestor to the submenu that holds it (CSS draws
 * the indicator). Pages below a menu item (for example a single course under the catalogue)
 * mark the submenu only, never the link itself.
 */

defined('ABSPATH') || exit;

/**
 * Path of the current request, without the home path prefix or trailing slash ("" for the home page).
 */
function svlti_nav_current_path(): string
{
  static $path = null;
  if ($path === null) {
    $uri = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
    $path = svlti_nav_normalise_path((string) wp_parse_url($uri, PHP_URL_PATH));
  }
  return $path;
}

/**
 * Lower-case path without the home path prefix and without leading or trailing slashes.
 */
function svlti_nav_normalise_path(string $path): string
{
  $home = trim((string) wp_parse_url(home_url('/'), PHP_URL_PATH), '/');
  $path = trim(strtolower(rawurldecode($path)), '/');
  if ($home !== '' && ($path === $home || str_starts_with($path, $home . '/'))) {
    $path = trim(substr($path, strlen($home)), '/');
  }
  return $path;
}

/**
 * Path of a menu link, or null when it points to another site.
 */
function svlti_nav_link_path(string $url): ?string
{
  $parts = wp_parse_url($url);
  if (!is_array($parts)) {
    return null;
  }
  if (!empty($parts['host'])) {
    $site = wp_parse_url(home_url('/'), PHP_URL_HOST);
    if (strtolower($parts['host']) !== strtolower((string) $site)) {
      return null;
    }
  }
  return svlti_nav_normalise_path($parts['path'] ?? '');
}

function svlti_nav_mark_current_link(string $content, array $block): string
{
  if (is_admin() || empty($block['attrs']['url'])) {
    return $content;
  }
  $link = svlti_nav_link_path((string) $block['attrs']['url']);
  if ($link === null || $link === '') {
    return $content;
  }
  $current = svlti_nav_current_path();
  $exact = $current === $link;
  if (!$exact && !str_starts_with($current, $link . '/')) {
    return $content;
  }

  $tags = new WP_HTML_Tag_Processor($content);
  if ($tags->next_tag('li')) {
    $tags->add_class($exact ? 'current-menu-item' : 'svlti-nav-ancestor');
  }
  if ($exact && $tags->next_tag(array('tag_name' => 'a', 'class_name' => 'wp-block-navigation-item__content'))) {
    $tags->set_attribute('aria-current', 'page');
  }
  return $tags->get_updated_html();
}
add_filter('render_block_core/navigation-link', 'svlti_nav_mark_current_link', 10, 2);

function svlti_nav_mark_current_submenu(string $content): string
{
  if (is_admin() || (strpos($content, 'current-menu-item') === false && strpos($content, 'svlti-nav-ancestor') === false)) {
    return $content;
  }
  $tags = new WP_HTML_Tag_Processor($content);
  if ($tags->next_tag('li')) {
    $tags->add_class('current-menu-ancestor');
  }
  return $tags->get_updated_html();
}
add_filter('render_block_core/navigation-submenu', 'svlti_nav_mark_current_submenu', 10, 1);
