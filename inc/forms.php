<?php
/**
 * The site's own forms: General Inquiries, Volunteer sign-up and Course registration.
 *
 * Each one shows when SVLTI Settings > Forms has no Google Form link or plugin shortcode for it. Entries
 * are saved in WordPress, where only Administrators and SVLTI Form Viewers can read them
 * (inc/submissions.php). Works without JavaScript.
 *
 * Spam and abuse: hidden trap field, same-site check and a limit per visitor. There is deliberately no
 * nonce: visitors are logged out, so it would protect nothing, and it would break on cached pages.
 */

if (!defined('ABSPATH')) {
  exit;
}

const SVLTI_FORM_HOURLY_LIMIT = 10;

/** Form definitions. field => label, type, required, options, autocomplete. */
function svlti_form_types(): array
{
  $name  = array('label' => 'Name', 'type' => 'text', 'required' => true, 'autocomplete' => 'name');
  $email = array('label' => 'Email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email');
  $phone = array('label' => 'Phone number', 'type' => 'tel', 'required' => false, 'autocomplete' => 'tel');
  return array(
    'general' => array(
      'title'  => 'General inquiry',
      'button' => 'Send message',
      'done'   => 'Thank you, we will get back to you.',
      'fields' => array(
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'about'   => array('label' => 'I am a', 'type' => 'select', 'required' => true, 'options' => array('Parent', 'Student', 'Partner', 'Volunteer', 'Donor or sponsor', 'Other')),
        'other'   => array('label' => 'If other, please specify', 'type' => 'text', 'required' => false, 'when' => array('about', 'Other')),
        'message' => array('label' => 'Message', 'type' => 'textarea', 'required' => true, 'help' => 'Please do not include passwords or sensitive personal information.'),
      ),
    ),
    'volunteer' => array(
      'title'  => 'Volunteer sign-up',
      'button' => 'Send my details',
      'done'   => 'Thank you for offering to volunteer. We will get back to you.',
      'fields' => array(
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'role'    => array('label' => 'How would you like to help?', 'type' => 'select', 'required' => true, 'options' => array('English teaching', 'Computer skills', 'Hospitality mentoring', 'Building projects', 'Others')),
        'message' => array('label' => 'Tell us about your skills and when you are free', 'type' => 'textarea', 'required' => false, 'help' => 'Please do not include passwords or sensitive personal information.'),
      ),
    ),
    'course' => array(
      'title'  => 'Course registration',
      'button' => 'Send my registration',
      'done'   => 'Thank you. We have received your registration and will contact you about the next steps.',
      'review' => true, // the student checks the details before sending (PRD, registration)
      'fields' => array(
        'name'    => $name,
        'phone'   => array('required' => true) + $phone,
        'email'   => array('required' => false) + $email,
        'message' => array('label' => 'Questions or anything we should know', 'type' => 'textarea', 'required' => false, 'help' => 'Please do not include passwords or sensitive personal information.'),
      ),
    ),
  );
}

/** Result of the current request: array(type, values, errors). Empty when no form was sent. */
function svlti_form_state(?array $set = null): array
{
  static $state = array();
  if (null !== $set) {
    $state = $set;
  }
  return $state;
}

/** Clean one submitted value for its field type. */
function svlti_form_clean($raw, array $field): string
{
  if (!is_string($raw)) {
    return '';
  }
  switch ($field['type']) {
    case 'email':
      return sanitize_email(substr($raw, 0, 200));
    case 'textarea':
      return trim(mb_substr(sanitize_textarea_field($raw), 0, 3000));
    case 'select':
      return in_array($raw, $field['options'], true) ? $raw : '';
    case 'tel':
      return trim(substr(preg_replace('/[^\d+() .\-]/', '', $raw), 0, 40));
    default:
      return trim(mb_substr(sanitize_text_field($raw), 0, 200));
  }
}

/** True once this visitor has sent too many entries in an hour. The address is only kept as a hash, for an hour. */
function svlti_form_over_limit(): bool
{
  $ip  = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
  $key = 'svlti_form_' . substr(wp_hash($ip), 0, 20);
  $n   = (int) get_transient($key);
  if ($n >= SVLTI_FORM_HOURLY_LIMIT) {
    return true;
  }
  set_transient($key, $n + 1, HOUR_IN_SECONDS);
  return false;
}

function svlti_handle_form(): void
{
  // phpcs:disable WordPress.Security.NonceVerification.Missing -- public form, see the file comment.
  if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !isset($_POST['svlti_form']) || !is_string($_POST['svlti_form'])) {
    return;
  }
  $type  = sanitize_key(wp_unslash($_POST['svlti_form']));
  $types = svlti_form_types();
  if (!isset($types[$type]) || !is_singular()) {
    return;
  }
  $post_id = get_queried_object_id();
  if ('course' === $type && (!is_singular('course') || 'form' !== svlti_course_enrol($post_id)['mode'])) {
    return;
  }
  nocache_headers();
  $raw = isset($_POST['svlti_f']) && is_array($_POST['svlti_f']) ? wp_unslash($_POST['svlti_f']) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned per field below.
  // phpcs:enable
  $done = add_query_arg('sent', $type, get_permalink($post_id)) . '#svlti-form-' . $type;

  // Bots fill in every field, including the hidden one. Show them the normal thank-you page.
  if (!empty($raw['website'])) {
    wp_safe_redirect($done, 303);
    exit;
  }

  $values = array();
  $errors = array();
  foreach ($types[$type]['fields'] as $key => $field) {
    $values[$key] = svlti_form_clean($raw[$key] ?? '', $field);
    $given = isset($raw[$key]) && is_string($raw[$key]) && '' !== trim($raw[$key]);
    if ('email' === $field['type'] && $given && !is_email($values[$key])) {
      $errors[$key] = 'Enter an email address like name@example.org.';
      $values[$key] = sanitize_text_field($raw[$key]);
    } elseif ('tel' === $field['type'] && $given && strlen(preg_replace('/\D/', '', $values[$key])) < 6) {
      $errors[$key] = 'Enter a phone number with at least 6 digits.';
    } elseif ($field['required'] && '' === $values[$key]) {
      $errors[$key] = 'select' === $field['type'] ? 'Choose one option.' : 'Fill in this field.';
    }
  }
  foreach ($types[$type]['fields'] as $key => $field) {
    if (isset($field['when'])) {
      if (($values[$field['when'][0]] ?? '') !== $field['when'][1]) {
        $values[$key] = ''; // only kept when it applies
      } elseif ('' === $values[$key]) {
        $errors[$key] = 'Fill in this field.';
      }
    }
  }
  $review = !empty($types[$type]['review']);
  if ($review && !empty($_POST['svlti_edit'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
    svlti_form_state(array('type' => $type, 'values' => $values, 'errors' => array()));
    return;
  }
  if ('1' !== ($raw['consent'] ?? '')) {
    $errors['consent'] = 'Tick the box so that we may use your details to reply.';
  }
  if (!$errors && $review && empty($_POST['svlti_confirm'])) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
    svlti_form_state(array('type' => $type, 'values' => $values, 'errors' => array(), 'review' => true));
    return;
  }

  $origin = isset($_SERVER['HTTP_ORIGIN']) ? wp_parse_url(esc_url_raw(wp_unslash($_SERVER['HTTP_ORIGIN'])), PHP_URL_HOST) : '';
  if ($origin && $origin !== wp_parse_url(home_url(), PHP_URL_HOST)) {
    $errors['form'] = 'Please send the form from our own website.';
  } elseif (!$errors && !svlti_turnstile_passed()) {
    $errors['form'] = 'Please complete the spam check and send again.';
  } elseif (!$errors && svlti_form_over_limit()) {
    $errors['form'] = 'Too many messages were sent from this connection. Please try again in an hour.';
  }

  if (!$errors) {
    if ('course' === $type) {
      $values = array('course' => get_the_title($post_id)) + $values;
    }
    if (svlti_save_submission($type, $values)) {
      wp_safe_redirect($done, 303);
      exit;
    }
    $errors['form'] = 'Sorry, we could not save your message. Please try again.';
  }
  svlti_form_state(array('type' => $type, 'values' => $values, 'errors' => $errors));
}
add_action('template_redirect', 'svlti_handle_form', 5);

/** Print one of the site's own forms, with its thank-you message or errors. */
function svlti_builtin_form(string $type): void
{
  $form = svlti_form_types()[$type] ?? null;
  if (!$form) {
    return;
  }
  $id     = 'svlti-form-' . $type;
  $state  = svlti_form_state();
  $mine   = ($state['type'] ?? '') === $type;
  $values = $mine ? $state['values'] : array();
  $errors = $mine ? $state['errors'] : array();

  // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks which message to show.
  if (!$errors && isset($_GET['sent']) && $_GET['sent'] === $type) {
    $help = svlti_form_help_html();
    printf('<div id="%s" class="svlti-form-done" role="status"><p>%s</p>%s</div>', esc_attr($id), esc_html($form['done']), $help); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
    return;
  }

  if ($mine && !empty($state['review'])) {
    printf('<form id="%1$s" class="svlti-own-form svlti-own-form--review" method="post" action="%2$s#%1$s">', esc_attr($id), esc_url(get_permalink(get_queried_object_id())));
    echo '<h3 class="svlti-own-form__review-title" tabindex="-1">Check your details</h3><dl class="svlti-own-form__review">';
    foreach ($form['fields'] as $key => $field) {
      if ('' !== (string) ($values[$key] ?? '')) {
        printf('<div><dt>%s</dt><dd>%s</dd></div>', esc_html($field['label']), nl2br(esc_html($values[$key])));
      }
    }
    echo '</dl>';
    printf('<input type="hidden" name="svlti_form" value="%s" /><input type="hidden" name="svlti_f[consent]" value="1" />', esc_attr($type));
    foreach ($values as $key => $value) {
      printf('<input type="hidden" name="svlti_f[%s]" value="%s" />', esc_attr($key), esc_attr($value));
    }
    echo svlti_turnstile_widget(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
    echo '<div class="svlti-own-form__actions"><button type="submit" name="svlti_confirm" value="1" class="svlti-btn">Confirm and send</button><button type="submit" name="svlti_edit" value="1" class="svlti-btn svlti-btn--secondary">Change my details</button></div></form>';
    return;
  }

  printf('<form id="%1$s" class="svlti-own-form" method="post" action="%2$s#%1$s" novalidate>', esc_attr($id), esc_url(get_permalink(get_queried_object_id())));
  printf('<input type="hidden" name="svlti_form" value="%s" />', esc_attr($type));
  if ($errors) {
    echo '<div class="svlti-form-alert" role="alert"><p>' . esc_html($errors['form'] ?? 'Please check the marked fields below.') . '</p></div>';
  }
  foreach ($form['fields'] as $key => $field) {
    $fid    = $id . '-' . $key;
    $value  = (string) ($values[$key] ?? '');
    $attrs  = sprintf('id="%s" name="svlti_f[%s]"', esc_attr($fid), esc_attr($key));
    $attrs .= $field['required'] ? ' required' : '';
    $described = trim((isset($field['help']) ? $fid . '-help ' : '') . (isset($errors[$key]) ? $fid . '-error' : ''));
    $attrs .= isset($errors[$key]) ? ' aria-invalid="true"' : '';
    $attrs .= '' !== $described ? ' aria-describedby="' . esc_attr($described) . '"' : '';
    $attrs .= isset($field['autocomplete']) ? ' autocomplete="' . esc_attr($field['autocomplete']) . '"' : '';
    printf('<div class="svlti-own-form__field%s">', isset($field['when']) ? ' svlti-own-form__field--when' : '');
    printf('<label for="%s">%s%s</label>', esc_attr($fid), esc_html($field['label']), $field['required'] ? '' : ' <span class="svlti-own-form__optional">(optional)</span>');
    // $attrs is built from escaped parts above.
    if ('textarea' === $field['type']) {
      echo '<textarea ' . $attrs . ' rows="5" maxlength="3000">' . esc_textarea($value) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput
    } elseif ('select' === $field['type']) {
      echo '<select ' . $attrs . '><option value="">Choose one</option>'; // phpcs:ignore WordPress.Security.EscapeOutput
      foreach ($field['options'] as $option) {
        printf('<option value="%1$s"%2$s>%1$s</option>', esc_attr($option), selected($value, $option, false));
      }
      echo '</select>';
    } else {
      printf('<input type="%s" value="%s" maxlength="200" %s />', esc_attr($field['type']), esc_attr($value), $attrs); // phpcs:ignore WordPress.Security.EscapeOutput
    }
    if (isset($field['help'])) {
      printf('<p class="svlti-own-form__help" id="%s-help">%s</p>', esc_attr($fid), esc_html($field['help']));
    }
    if (isset($errors[$key])) {
      printf('<p class="svlti-own-form__error" id="%s-error">%s</p>', esc_attr($fid), esc_html($errors[$key]));
    }
    echo '</div>';
  }

  // Trap for bots: hidden from people and from screen readers.
  printf('<div class="svlti-own-form__trap" aria-hidden="true"><label for="%1$s-website">Leave this empty</label><input type="text" id="%1$s-website" name="svlti_f[website]" tabindex="-1" autocomplete="off" /></div>', esc_attr($id));

  $policy = function_exists('get_privacy_policy_url') ? get_privacy_policy_url() : '';
  printf(
    '<div class="svlti-own-form__field svlti-own-form__consent"><input type="checkbox" id="%1$s-consent" name="svlti_f[consent]" value="1" required%2$s /><label for="%1$s-consent">I consent to SVLTI collecting and using these personal details to respond to me, in line with the PDPA.%3$s</label>%4$s</div>',
    esc_attr($id),
    isset($errors['consent']) ? ' aria-invalid="true" aria-describedby="' . esc_attr($id) . '-consent-error"' : '',
    $policy ? ' <a href="' . esc_url($policy) . '">Privacy policy</a>' : '',
    isset($errors['consent']) ? '<p class="svlti-own-form__error" id="' . esc_attr($id) . '-consent-error">' . esc_html($errors['consent']) . '</p>' : ''
  );
  if (empty($form['review'])) {
    echo svlti_turnstile_widget(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
  }
  printf('<button type="submit" class="svlti-btn">%s</button></form>', esc_html(!empty($form['review']) ? 'Check my details' : $form['button']));
}

/** "Questions? Contact us" line: shown in the course form and in every thank-you message (PRD: help path). */
function svlti_form_help_html(): string
{
  $page  = svlti_page_url('contact/general-inquiries');
  $email = svlti_setting('contact_email');
  if ($page === '' && $email === '') {
    return '';
  }
  $parts = array();
  if ($email !== '') {
    $parts[] = 'email <a href="mailto:' . esc_attr(antispambot($email)) . '">' . esc_html(antispambot($email)) . '</a>';
  }
  if ($page !== '') {
    $parts[] = '<a href="' . esc_url($page) . '">send us a message</a>';
  }
  return '<p class="svlti-form-help">Questions or need help? Please ' . implode(' or ', $parts) . '.</p>';
}

/* ---------- Optional spam check: Cloudflare Turnstile (SVLTI Settings > Forms) ---------- */

function svlti_turnstile_on(): bool
{
  return svlti_has_setting('turnstile_site') && svlti_has_setting('turnstile_secret');
}

function svlti_turnstile_widget(): string
{
  if (!svlti_turnstile_on()) {
    return '';
  }
  wp_enqueue_script('svlti-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array('in_footer' => true, 'strategy' => 'defer'));
  return '<div class="cf-turnstile svlti-own-form__captcha" data-sitekey="' . esc_attr(svlti_setting('turnstile_site')) . '"></div>';
}

/** True when the spam check is off, or Cloudflare confirms the visitor's token. */
function svlti_turnstile_passed(): bool
{
  if (!svlti_turnstile_on()) {
    return true;
  }
  // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the token is the check.
  $token = isset($_POST['cf-turnstile-response']) && is_string($_POST['cf-turnstile-response']) ? sanitize_text_field(wp_unslash($_POST['cf-turnstile-response'])) : '';
  if ($token === '') {
    return false;
  }
  $response = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
    'timeout' => 10,
    'body'    => array(
      'secret'   => svlti_setting('turnstile_secret'),
      'response' => $token,
      'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '',
    ),
  ));
  $body = is_wp_error($response) ? array() : json_decode((string) wp_remote_retrieve_body($response), true);
  return !empty($body['success']);
}
