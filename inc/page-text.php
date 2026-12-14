<?php
/**
 * Text that staff edit in WP Admin.
 *
 * - svlti_page_accordion(): the page's own content, with every "Details" block shown as an accordion item.
 *   Used on Policies, Student Conduct, Assessments and Fees, and for the FAQs on General Inquiries.
 * - Home Page Text: one screen (Pages > Home Page Text) for the words on the home page.
 * - svlti_lines(): reads "one per line, parts separated by |" boxes.
 */

if (!defined('ABSPATH')) {
  exit;
}

/** "a | b" per line => list of arrays with exactly $parts trimmed strings. Lines with an empty first part are skipped. */
function svlti_lines($text, int $parts = 2): array
{
  $rows = array();
  foreach (preg_split('/\R/u', (string) $text) as $line) {
    $row = array_pad(array_map('trim', explode('|', $line, $parts)), $parts, '');
    if ($row[0] !== '') {
      $rows[] = $row;
    }
  }
  return $rows;
}

/** Block markup for a list of [question, answer HTML] as Details blocks (starter content). */
function svlti_details_markup(array $items): string
{
  $out = '';
  foreach ($items as $item) {
    $out .= "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . esc_html($item[0]) . "</summary><!-- wp:paragraph -->\n<p>" . wp_kses_post($item[1]) . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
  }
  return $out;
}

/** Split page content into parts: array('html' => ...) or array('items' => [[title, body], ...]). */
function svlti_page_parts(string $content): array
{
  $parts = array();
  foreach (parse_blocks($content) as $block) {
    if ('core/details' === $block['blockName'] && preg_match('#<summary[^>]*>(.*?)</summary>#s', $block['innerHTML'], $m)) {
      $title = html_entity_decode(trim(wp_strip_all_tags($m[1])), ENT_QUOTES, 'UTF-8');
      $item  = array($title, implode('', array_map('render_block', $block['innerBlocks'])));
      $last  = count($parts) - 1;
      if ($last >= 0 && isset($parts[$last]['items'])) {
        $parts[$last]['items'][] = $item;
      } else {
        $parts[] = array('items' => array($item));
      }
      continue;
    }
    $html = render_block($block);
    if (trim($html) !== '') {
      $parts[] = array('html' => $html);
    }
  }
  return $parts;
}

/**
 * Print the current page's content with its Details blocks as accordions.
 * The first accordion gets $id (so a search box can target it). An empty page shows $starter, a pattern slug.
 */
function svlti_page_accordion(string $id, string $starter = ''): void
{
  $content = trim((string) get_post_field('post_content', get_queried_object_id()));
  if ($content === '' && $starter !== '') {
    $pattern = WP_Block_Patterns_Registry::get_instance()->get_registered($starter);
    $content = $pattern['content'] ?? '';
  }
  $n = 0;
  foreach (svlti_page_parts($content) as $part) {
    if (isset($part['items'])) {
      $n++;
      svlti_accordion($part['items'], $n === 1 ? $id : $id . '-group-' . $n);
    } else {
      echo '<div class="svlti-page-text">' . $part['html'] . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered page blocks, as the_content prints them.
    }
  }
}

/* ---------- Pages > Home Page Text ---------- */

const SVLTI_HOME_OPTION = 'svlti_home_text';

/** key => label, type, help, default. */
function svlti_home_fields(): array
{
  return array(
    'hero_lead'      => array('Text under the main heading', 'textarea', '', 'Learn more about the Siloam Vocational & Life Skills Training Institute, where excellence in education shapes well-rounded global citizens.'),
    'who_title'      => array('Who we are: heading', 'text', '', 'A vocational school being built in Kampong Thom, Cambodia'),
    'who_text'       => array('Who we are: text', 'textarea', 'Leave an empty line between paragraphs.', "Siloam Vocational and Life Skills Training Institute (SVLTI) will train youth and women in hospitality, tourism, food, retail and wellness skills. It is slated to open in 2027. While we build, we already run English, leadership and computer literacy classes for youth in our temporary training facility.\n\nThe institute supports vocational skills, the tourism workforce, jobs for rural youth and the empowerment of women. Students will train in four planned learning labs: a hostel, an open space cafeteria, a multipurpose hall and a retail space.\n\nLocated in The Learners’ Village, SVLTI is run by Cambodian staff at the Siloam Mission & Development Cambodia Organisation (SMDCO), which is registered with the Ministry of Interior (No. 4202/Brokor). SiloamXperience Outreach Limited (SOL) in Singapore supports our work."),
    'facts'          => array('Figures', 'textarea', 'One per line: number | what it counts. Example: 20+ | villages reached by our work', "20+ | villages reached by our work\n6,000–7,000 | households in those villages\n20,000+ | people in those villages\n200 | students a year is our enrolment aim"),
    'programs_title' => array('Programs: heading', 'text', '', 'Students learn by doing'),
    'programs_lead'  => array('Programs: introduction', 'textarea', '', 'Each program will be taught in our classrooms, training rooms and learning labs, with both practical and on-the-job training. Training is planned to start in 2027.'),
    'programs'       => array('Programs', 'textarea', 'One per line: program | short description. A program links to its course when a published course has the same title.', "Character Development and Foundational Skills\nEnglish | Speak, read and write the English you need at work.\nComputer Literacy | Use a computer, write documents, make spreadsheets and use the internet safely.\nHospitality and Tourism | Front-of-house and concierge operations, food and beverage (F&B) and mixology, event management and digital innovation.\nFood and Beverage Preparation | Technical culinary abilities, safety compliance and operational organisation.\nBeauty and Personal Wellness | Build skills for beauty and wellness work.\nBusiness and Retail | Customer service, selling and shop skills, as well as omnichannel storefront and e-commerce operations."),
    'mission'        => array('Our Mission', 'textarea', 'Leave an empty line between paragraphs.', "We partner with communities in Cambodia to break the cycle of poverty. Through quality education, skills training, and hands-on support, we help people build better lives for themselves and their families.\n\nEvery person deserves the chance to succeed, no matter how difficult their situation. We believe that when individuals grow stronger, entire communities transform."),
    'vision'         => array('Our Vision', 'textarea', 'Leave an empty line between paragraphs.', "We dream of a world where every person can live with dignity, respect, and reach their full potential.\n\nWe’re building an inclusive community at The Learners’ Village in rural Cambodia. Here, people learn job skills and life skills that help them create better futures for themselves and their families."),
    'values'         => array('Core values', 'textarea', 'One per line.', "Service-oriented\nIntegrity\nLearner’s Posture\nOpen-Mindedness\nAppreciation\nMindfulness and Mission-focused"),
  );
}

/** A home page text. An emptied box stays empty; a box never saved shows its default. */
function svlti_home_text(string $key): string
{
  $saved = get_option(SVLTI_HOME_OPTION, array());
  if (is_array($saved) && isset($saved[$key]) && is_string($saved[$key])) {
    return trim($saved[$key]);
  }
  return svlti_home_fields()[$key][3] ?? '';
}

/** Escaped paragraphs from a text box (empty line = new paragraph). */
function svlti_home_paragraphs(string $key, string $class = ''): string
{
  $out = '';
  foreach (preg_split('/\R\s*\R/u', svlti_home_text($key), -1, PREG_SPLIT_NO_EMPTY) as $text) {
    $out .= '<p' . ($class !== '' ? ' class="' . esc_attr($class) . '"' : '') . '>' . nl2br(esc_html(trim($text))) . '</p>';
  }
  return $out;
}

add_action('admin_init', static function () {
  register_setting('svlti_home_group', SVLTI_HOME_OPTION, array(
    'type'              => 'array',
    'sanitize_callback' => static function ($input) {
      $clean = array();
      foreach (svlti_home_fields() as $key => $field) {
        if (is_array($input) && isset($input[$key]) && is_string($input[$key])) {
          $clean[$key] = 'textarea' === $field[1] ? sanitize_textarea_field($input[$key]) : sanitize_text_field($input[$key]);
        }
      }
      return $clean;
    },
  ));
});
// The Settings API asks for manage_options by default; Content Editors may save this one page.
add_filter('option_page_capability_svlti_home_group', static fn() => 'edit_others_pages');

add_action('admin_menu', static function () {
  add_submenu_page('edit.php?post_type=page', 'Home Page Text', 'Home Page Text', 'edit_others_pages', 'svlti-home-text', 'svlti_home_text_screen');
});

function svlti_home_text_screen(): void
{
  if (!current_user_can('edit_others_pages')) {
    wp_die(esc_html__('You do not have permission to view this page.', 'svlti'));
  }
  echo '<div class="wrap"><h1>Home Page Text</h1><p>The words on the home page. Other pages are edited under Pages.</p>';
  settings_errors();
  echo '<form method="post" action="options.php">';
  settings_fields('svlti_home_group');
  echo '<table class="form-table" role="presentation"><tbody>';
  foreach (svlti_home_fields() as $key => [$label, $type, $help]) {
    $name  = SVLTI_HOME_OPTION . '[' . $key . ']';
    $value = svlti_home_text($key);
    printf('<tr><th scope="row"><label for="svlti-home-%1$s">%2$s</label></th><td>', esc_attr($key), esc_html($label));
    if ('textarea' === $type) {
      printf('<textarea id="svlti-home-%1$s" name="%2$s" rows="%3$d" class="large-text">%4$s</textarea>', esc_attr($key), esc_attr($name), (int) min(16, 3 + substr_count($value, "\n") * 2), esc_textarea($value));
    } else {
      printf('<input id="svlti-home-%1$s" name="%2$s" type="text" class="large-text" value="%3$s" />', esc_attr($key), esc_attr($name), esc_attr($value));
    }
    echo ($help !== '' ? '<p class="description">' . esc_html($help) . '</p>' : '') . '</td></tr>';
  }
  echo '</tbody></table>';
  submit_button();
  echo '</form></div>';
}
