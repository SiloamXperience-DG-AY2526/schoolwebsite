<?php
/**
 * Title: Volunteer Project Card
 * Slug: svlti/project-grid
 */

defined('ABSPATH') || exit;

if (!defined('SVLTI_PROJECT_POST_TYPE')) {
  define('SVLTI_PROJECT_POST_TYPE', 'volunteer-project');
  define('SVLTI_PROJECT_TAXONOMY', 'project-category');
}

// Helpers
if (!function_exists('svlti_projects_build_url')) {
  function svlti_projects_build_url(array $overrides = []): string {
    // Only carry over the args this listing understands; never echo arbitrary query args back.
    $current = [];
    foreach (['cat', 'paged'] as $k) {
      if (isset($_GET[$k]) && is_scalar($_GET[$k]) && $_GET[$k] !== '') {
        $current[$k] = $k === 'paged' ? absint(wp_unslash($_GET[$k])) : sanitize_title(wp_unslash($_GET[$k]));
      }
    }

    // Apply overrides (support null to remove param)
    foreach ($overrides as $k => $v) {
      if ($v === null) {
        unset($current[$k]);
      } else {
        $current[$k] = $v;
      }
    }

    // reset pagination if filter changes
    if (isset($overrides['cat'])) {
      $current['paged'] = 1;
    }

    // Start from the page URL without any query string so unknown args are dropped.
    $base = get_queried_object_id() ? get_permalink(get_queried_object_id()) : home_url('/');
    return add_query_arg($current, $base);
  }
}

if (!function_exists('svlti_get_projects_query')) {
  function svlti_get_projects_query(string $cat_slug = 'all', int $per_page = 9): WP_Query {
    $args = [
      'post_type'      => SVLTI_PROJECT_POST_TYPE,
      'post_status'    => 'publish',
      'posts_per_page' => $per_page,
      'paged'          => max(1, (int) get_query_var('paged', 1)),
    ];

    if ($cat_slug !== '' && $cat_slug !== 'all') {
      $args['tax_query'] = [
        [
          'taxonomy' => SVLTI_PROJECT_TAXONOMY,
          'field'    => 'slug',
          'terms'    => [$cat_slug],
        ],
      ];
    }

    return new WP_Query($args);
  }
}

if (!function_exists('svlti_project_card_data')) {
  function svlti_project_card_data(int $post_id): array {
    $title = get_the_title($post_id);

    // Prefer an ACF excerpt field if you have one; fallback to WP excerpt / trimmed content
    $acf_excerpt = svlti_field('excerpt', $post_id);
    $excerpt = $acf_excerpt ?: get_the_excerpt($post_id);
    if (!$excerpt) {
      $excerpt = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $post_id)), 22);
    }

    // Category pills: all assigned terms
    $terms = svlti_visible_terms(get_the_terms($post_id, SVLTI_PROJECT_TAXONOMY));


    return [
      'title'      => $title,
      'excerpt'    => $excerpt,
      'terms'      => $terms,
      'permalink'  => get_permalink($post_id),
      'has_thumb'  => has_post_thumbnail($post_id),
      'thumb_html' => get_the_post_thumbnail($post_id, 'large', [
        'alt'   => esc_attr($title),
        'class' => 'w-full h-[220px] object-cover', // matches screenshot proportions
      ]),
    ];
  }
}

// ---------- Current filter ----------
$current_cat = isset($_GET['cat']) && is_scalar($_GET['cat']) ? sanitize_title(wp_unslash($_GET['cat'])) : 'all';
if ($current_cat === '') {
  $current_cat = 'all';
}

// Get terms for pills
$cat_terms = svlti_visible_terms(get_terms([
  'taxonomy'   => SVLTI_PROJECT_TAXONOMY,
  'hide_empty' => false,
]));

// Query projects
$projects_q = svlti_get_projects_query($current_cat, 9);
?>

<!-- wp:group {"className":"w-full"} -->
<div class="wp-block-group w-full">

  <!-- Pills -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 place-items-center mb-10">
    <a href="<?= esc_url(svlti_projects_build_url(['cat' => 'all'])) ?>"
       class="w-full max-w-[420px] text-center
           px-8 py-4 rounded-full text-base font-medium
           border-2
           <?= esc_attr($current_cat === 'all' ? 'bg-[#247565] text-white' : 'bg-transparent border-gray-300 text-gray-600 hover:bg-white/50 transition') ?>">
      All
    </a>

    <?php if (!is_wp_error($cat_terms) && !empty($cat_terms)) : ?>
      <?php foreach ($cat_terms as $term) :
        $active = ($current_cat === $term->slug);
      ?>
        <a href="<?= esc_url(svlti_projects_build_url(['cat' => $term->slug])) ?>"
           class="w-full max-w-[420px] text-center
           px-8 py-4 rounded-full text-base font-medium
           border-2
           <?= esc_attr($active ? 'bg-[#247565] text-white' : 'bg-transparent border-gray-300 text-gray-600 hover:bg-white/50 transition') ?>
           transition">
          <?= esc_html($term->name) ?>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <!-- /wp:html -->

  <!-- Grid -->
  <!-- wp:group {"className":"grid grid-cols-1 md:grid-cols-3 gap-6 reveal-stagger"} -->
  <div class="wp-block-group grid grid-cols-1 md:grid-cols-3 gap-6 reveal-stagger">

    <!-- wp:html -->
    <?php if ($projects_q->have_posts()) : ?>
      <?php while ($projects_q->have_posts()) : $projects_q->the_post();
        $post_id = get_the_ID();
        $p = svlti_project_card_data($post_id);
      ?>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col shadow-sm hover:shadow-md transition-shadow">

          <figure>
            <?php if ($p['has_thumb']) : ?>
              <?= svlti_kses_image($p['thumb_html']) ?>
            <?php else : ?>
              <div class="w-full h-[220px]" style="background:#e5e7eb;"></div>
            <?php endif; ?>
          </figure>

          <div class="p-6 flex flex-col h-full">

            <h3 class="text-lg font-bold text-gray-900 mb-3">
              <?= esc_html($p['title']) ?>
            </h3>

            <p class="text-sm text-gray-600 mb-4">
              <?= esc_html($p['excerpt']) ?>
            </p>

            <?php if (!empty($p['terms'])) : ?>
              <div class="mb-5 flex flex-wrap gap-2">
                <?php foreach ($p['terms'] as $t) : ?>
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#CFEFE8] text-[#207860]">
                    <?= esc_html($t->name) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>


            <div class="mt-auto flex justify-end">
              <a href="<?= esc_url($p['permalink']) ?>"
                 class="inline-flex items-center justify-center px-5 py-2 rounded-md text-sm font-medium bg-[#247565] text-white hover:opacity-80 transition">
                I’m interested
              </a>
            </div>

          </div>
        </div>
      <?php endwhile; wp_reset_postdata(); ?>
    <?php else : ?>
      <?php
      if ($current_cat !== 'all') {
        echo svlti_empty_state('No projects in this category right now.', svlti_projects_build_url(['cat' => 'all']), 'Show all projects', 'md:col-span-3'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
      } else {
        echo svlti_empty_state('New volunteer projects are posted here when they open. You can still sign up below and we will be in touch.', svlti_page_url('get-involved/volunteer') . '#svlti-volunteer-signup', 'Go to the sign-up form', 'md:col-span-3'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
      }
      ?>
    <?php endif; ?>
    <!-- /wp:html -->

  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
