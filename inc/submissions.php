<?php
/**
 * Form submissions: storage, and the Form Submissions screen in WP Admin.
 *
 * Reading needs `svlti_view_submissions` (Administrator, SVLTI Form Viewer). Deleting needs
 * `svlti_delete_submissions` (Administrator). Entries are never public, never in the REST API and never
 * in search. Tools > Export / Erase Personal Data covers them too.
 */

if (!defined('ABSPATH')) {
  exit;
}

const SVLTI_SUBMISSION = 'svlti_submission';

add_action('init', static function () {
  register_post_type(SVLTI_SUBMISSION, array(
    'label'               => 'Form submissions',
    'public'              => false,
    'show_ui'             => false,
    'show_in_rest'        => false,
    'exclude_from_search' => true,
    'can_export'          => false,
    'rewrite'             => false,
    'query_var'           => false,
    'supports'            => array('title'),
    // Own capability names, so a Content Editor's rights over posts and pages do not reach these.
    'capability_type'     => array('svlti_submission', 'svlti_submissions'),
    'map_meta_cap'        => true,
  ));
});

/** Save an entry and email a notice. The email says only that something arrived, never who or what. */
function svlti_save_submission(string $type, array $values): bool
{
  $id = wp_insert_post(wp_slash(array(
    'post_type'   => SVLTI_SUBMISSION,
    'post_status' => 'private',
    'post_title'  => $values['name'] ?? '',
    'meta_input'  => array(
      '_svlti_type'   => $type,
      '_svlti_email'  => strtolower($values['email'] ?? ''),
      '_svlti_fields' => $values,
    ),
  )), true);
  if (is_wp_error($id)) {
    return false;
  }
  $to = svlti_setting('contact_email');
  if (is_email($to)) {
    $title = svlti_form_types()[$type]['title'];
    wp_mail(
      $to,
      sprintf('[%s] New %s', wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES), strtolower($title)),
      "Someone has filled in a form on the website.\n\nForm: $title\n\nLog in to read it:\n" . admin_url('admin.php?page=svlti-submissions&id=' . $id) . "\n"
    );
  }
  // Acknowledgment to the person (PRD: inquiry form). Fixed wording only: nothing they typed is sent back,
  // so the form cannot be used to send someone else a message.
  $reply_to = $values['email'] ?? '';
  if (is_email($reply_to)) {
    $name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    wp_mail(
      $reply_to,
      sprintf('%s: we received your %s', $name, strtolower(svlti_form_types()[$type]['title'])),
      "Thank you for contacting $name. We have received your message and usually reply within 2 to 3 business days.\n\nIf you did not fill in a form on our website, you can ignore this email.\n",
      is_email($to) ? array('Reply-To: ' . $to) : array()
    );
  }
  return true;
}

/** Field labels for a form type, plus the course name added on saving. */
function svlti_submission_labels(string $type): array
{
  $fields = svlti_form_types()[$type]['fields'] ?? array();
  return array('course' => 'Course') + array_map(static fn($f) => $f['label'], $fields);
}

/** The form type chosen in the filter, or ''. */
function svlti_submission_filter(): string
{
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
  $type = isset($_GET['form']) && is_string($_GET['form']) ? sanitize_key(wp_unslash($_GET['form'])) : '';
  return isset(svlti_form_types()[$type]) ? $type : '';
}

function svlti_submission_query(string $type, int $per_page, int $page = 1): WP_Query
{
  $args = array('post_type' => SVLTI_SUBMISSION, 'post_status' => 'private', 'posts_per_page' => $per_page, 'paged' => $page, 'orderby' => 'date', 'order' => 'DESC');
  if ('' !== $type) {
    $args['meta_query'] = array(array('key' => '_svlti_type', 'value' => $type));
  }
  return new WP_Query($args);
}

add_action('admin_menu', static function () {
  add_menu_page('Form Submissions', 'Form Submissions', 'svlti_view_submissions', 'svlti-submissions', 'svlti_submissions_screen', 'dashicons-email-alt', 26);
});

function svlti_submissions_screen(): void
{
  if (!current_user_can('svlti_view_submissions')) {
    wp_die(esc_html__('You do not have permission to view this page.', 'svlti'));
  }
  $base = admin_url('admin.php?page=svlti-submissions');
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only.
  $id = isset($_GET['id']) ? absint($_GET['id']) : 0;
  echo '<div class="wrap">';

  if ($id) {
    $post = get_post($id);
    echo '<h1>Form submission</h1><p><a href="' . esc_url($base) . '">&larr; All submissions</a></p>';
    if (!$post || SVLTI_SUBMISSION !== $post->post_type) {
      echo '<p>This submission no longer exists.</p></div>';
      return;
    }
    $type   = (string) get_post_meta($id, '_svlti_type', true);
    $values = (array) get_post_meta($id, '_svlti_fields', true);
    echo '<table class="widefat striped" style="max-width:800px"><tbody>';
    printf('<tr><th scope="row" style="width:30%%">Form</th><td>%s</td></tr>', esc_html(svlti_form_types()[$type]['title'] ?? $type));
    printf('<tr><th scope="row">Received</th><td>%s</td></tr>', esc_html(get_the_date('j F Y, g:i a', $post)));
    foreach (svlti_submission_labels($type) as $key => $label) {
      if ('' !== (string) ($values[$key] ?? '')) {
        $text = 'email' === $key ? '<a href="mailto:' . esc_attr($values[$key]) . '">' . esc_html($values[$key]) . '</a>' : nl2br(esc_html($values[$key]));
        printf('<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html($label), $text); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
      }
    }
    echo '</tbody></table>';
    if (current_user_can('svlti_delete_submissions')) {
      echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin-top:1.5em" onsubmit="return confirm(\'Delete this submission for good?\')">';
      echo '<input type="hidden" name="action" value="svlti_delete_submission" /><input type="hidden" name="id" value="' . (int) $id . '" />';
      wp_nonce_field('svlti_delete_submission_' . $id);
      echo '<button type="submit" class="button button-link-delete">Delete this submission</button></form>';
    }
    echo '</div>';
    return;
  }

  $type = svlti_submission_filter();
  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only.
  $page = max(1, isset($_GET['paged']) ? absint($_GET['paged']) : 1);
  $q    = svlti_submission_query($type, 20, $page);
  echo '<h1>Form Submissions</h1><p>Everyone who has filled in a form on the website. These are personal details: share them only with staff who need them, and delete them when they are no longer needed.</p>';
  echo '<form method="get" style="margin:1em 0"><input type="hidden" name="page" value="svlti-submissions" /><label for="svlti-form-filter">Form </label><select id="svlti-form-filter" name="form"><option value="">All forms</option>';
  foreach (svlti_form_types() as $key => $form) {
    printf('<option value="%s"%s>%s</option>', esc_attr($key), selected($type, $key, false), esc_html($form['title']));
  }
  echo '</select> <button class="button">Show</button> ';
  if ($q->have_posts()) {
    echo '<a class="button" href="' . esc_url(wp_nonce_url(admin_url('admin-post.php?action=svlti_export_submissions&form=' . $type), 'svlti_export_submissions')) . '">Download as spreadsheet (CSV)</a>';
  }
  echo '</form>';
  if (!$q->have_posts()) {
    echo '<p>No submissions yet.</p></div>';
    return;
  }
  echo '<table class="widefat striped"><thead><tr><th scope="col">Name</th><th scope="col">Form</th><th scope="col">Email</th><th scope="col">Phone</th><th scope="col">Received</th></tr></thead><tbody>';
  foreach ($q->posts as $post) {
    $values = (array) get_post_meta($post->ID, '_svlti_fields', true);
    $form   = svlti_form_types()[(string) get_post_meta($post->ID, '_svlti_type', true)]['title'] ?? '';
    printf(
      '<tr><td><a href="%s"><strong>%s</strong></a></td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>',
      esc_url(add_query_arg('id', $post->ID, $base)),
      esc_html($values['name'] ?? ''),
      esc_html($form . (empty($values['course']) ? '' : ': ' . $values['course'])),
      esc_html($values['email'] ?? ''),
      esc_html($values['phone'] ?? ''),
      esc_html(get_the_date('j M Y, g:i a', $post))
    );
  }
  echo '</tbody></table>';
  if ($q->max_num_pages > 1) {
    echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post(paginate_links(array('base' => add_query_arg('paged', '%#%', add_query_arg('form', $type, $base)), 'format' => '', 'total' => $q->max_num_pages, 'current' => $page))) . '</div></div>';
  }
  echo '</div>';
}

/** A spreadsheet runs a cell that starts with = + - or @ as a formula. A leading quote makes it plain text. */
function svlti_csv_cell(string $value): string
{
  return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
}

add_action('admin_post_svlti_export_submissions', static function () {
  if (!current_user_can('svlti_view_submissions')) {
    wp_die(esc_html__('You do not have permission to do this.', 'svlti'), '', array('response' => 403));
  }
  check_admin_referer('svlti_export_submissions');
  $type   = svlti_submission_filter();
  $labels = array();
  foreach ('' !== $type ? array($type) : array_keys(svlti_form_types()) as $t) {
    $labels += svlti_submission_labels($t);
  }
  nocache_headers();
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="svlti-submissions-' . gmdate('Y-m-d') . '.csv"');
  $out = fopen('php://output', 'w');
  fwrite($out, "\xEF\xBB\xBF"); // lets Excel read Khmer
  fputcsv($out, array_merge(array('Received', 'Form'), array_values($labels)), ',', '"', '');
  foreach (svlti_submission_query($type, -1)->posts as $post) {
    $values = (array) get_post_meta($post->ID, '_svlti_fields', true);
    $row    = array(get_the_date('Y-m-d H:i', $post), svlti_form_types()[(string) get_post_meta($post->ID, '_svlti_type', true)]['title'] ?? '');
    foreach (array_keys($labels) as $key) {
      $row[] = svlti_csv_cell((string) ($values[$key] ?? ''));
    }
    fputcsv($out, $row, ',', '"', '');
  }
  fclose($out);
  exit;
});

add_action('admin_post_svlti_delete_submission', static function () {
  $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
  check_admin_referer('svlti_delete_submission_' . $id);
  if (!current_user_can('svlti_delete_submissions') || SVLTI_SUBMISSION !== get_post_type($id)) {
    wp_die(esc_html__('You do not have permission to do this.', 'svlti'), '', array('response' => 403));
  }
  wp_delete_post($id, true);
  wp_safe_redirect(admin_url('admin.php?page=svlti-submissions'));
  exit;
});

/* ---------- Tools > Export / Erase Personal Data ---------- */

function svlti_submissions_by_email(string $email, int $page): array
{
  return get_posts(array('post_type' => SVLTI_SUBMISSION, 'post_status' => 'private', 'numberposts' => 50, 'paged' => $page, 'meta_query' => array(array('key' => '_svlti_email', 'value' => strtolower($email)))));
}

add_filter('wp_privacy_personal_data_exporters', static function ($list) {
  $list['svlti-submissions'] = array('exporter_friendly_name' => 'SVLTI form submissions', 'callback' => static function ($email, $page = 1) {
    $posts = svlti_submissions_by_email($email, (int) $page);
    $data  = array();
    foreach ($posts as $post) {
      $items  = array(array('name' => 'Received', 'value' => get_the_date('c', $post)));
      $values = (array) get_post_meta($post->ID, '_svlti_fields', true);
      foreach (svlti_submission_labels((string) get_post_meta($post->ID, '_svlti_type', true)) as $key => $label) {
        if ('' !== (string) ($values[$key] ?? '')) {
          $items[] = array('name' => $label, 'value' => $values[$key]);
        }
      }
      $data[] = array('group_id' => 'svlti-submissions', 'group_label' => 'Form submissions', 'item_id' => 'submission-' . $post->ID, 'data' => $items);
    }
    return array('data' => $data, 'done' => count($posts) < 50);
  });
  return $list;
});

add_filter('wp_privacy_personal_data_erasers', static function ($list) {
  $list['svlti-submissions'] = array('eraser_friendly_name' => 'SVLTI form submissions', 'callback' => static function ($email) {
    $posts = svlti_submissions_by_email($email, 1); // always page 1: each pass deletes what it finds
    foreach ($posts as $post) {
      wp_delete_post($post->ID, true);
    }
    return array('items_removed' => (bool) $posts, 'items_retained' => false, 'messages' => array(), 'done' => count($posts) < 50);
  });
  return $list;
});
