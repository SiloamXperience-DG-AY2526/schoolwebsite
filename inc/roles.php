<?php
/**
 * Staff accounts. Visitors need no account. Two roles are added to WordPress's own:
 *
 * - SVLTI Form Viewer: sees who filled in the site's forms (Form Submissions) and nothing else.
 * - SVLTI Content Editor: edits pages, courses, events, news, team and the home page text. Cannot see
 *   form submissions, SVLTI Settings (payment link, forms), plugins, themes or users.
 *
 * Administrators can do both and are the only ones who can delete submissions.
 * Give someone a role in Users > Add New > Role.
 */

if (!defined('ABSPATH')) {
  exit;
}

const SVLTI_ROLES_VERSION = '1';

function svlti_install_roles(): void
{
  if (get_option('svlti_roles_version') === SVLTI_ROLES_VERSION) {
    return;
  }
  remove_role('svlti_form_viewer');
  add_role('svlti_form_viewer', 'SVLTI Form Viewer', array('read' => true, 'svlti_view_submissions' => true));

  // WordPress's Editor rights, minus the right to save unfiltered HTML or scripts.
  $editor = get_role('editor');
  $caps = $editor ? $editor->capabilities : array('read' => true, 'edit_posts' => true, 'edit_pages' => true);
  unset($caps['unfiltered_html']);
  remove_role('svlti_content_editor');
  add_role('svlti_content_editor', 'SVLTI Content Editor', $caps);

  $admin = get_role('administrator');
  if ($admin) {
    $admin->add_cap('svlti_view_submissions');
    $admin->add_cap('svlti_delete_submissions');
  }
  update_option('svlti_roles_version', SVLTI_ROLES_VERSION);
}
add_action('init', 'svlti_install_roles', 5);

/** True for an account that can only look at submissions. */
function svlti_is_form_viewer_only(): bool
{
  return current_user_can('svlti_view_submissions') && !current_user_can('edit_posts');
}

/** Form Viewers land on the submissions list; the empty Dashboard is hidden for them. */
function svlti_form_viewer_login_redirect($redirect_to, $requested, $user)
{
  if ($user instanceof WP_User && user_can($user, 'svlti_view_submissions') && !user_can($user, 'edit_posts')) {
    return admin_url('admin.php?page=svlti-submissions');
  }
  return $redirect_to;
}
add_filter('login_redirect', 'svlti_form_viewer_login_redirect', 10, 3);

add_action('admin_menu', static function () {
  if (svlti_is_form_viewer_only()) {
    remove_menu_page('index.php');
  }
}, 99);

add_action('load-index.php', static function () {
  if (svlti_is_form_viewer_only()) {
    wp_safe_redirect(admin_url('admin.php?page=svlti-submissions'));
    exit;
  }
});
