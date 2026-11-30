<?php

/**
 * Title: Blogs Listing
 * Slug: svlti/blogs-grid
 */

defined('ABSPATH') || exit;

if (!defined('SVLTI_BLOG_POST_TYPE')) {
    define('SVLTI_BLOG_POST_TYPE', 'blogs');
    define('SVLTI_BLOG_CATEGORY', 'blog-category');
}

if (!function_exists('svlti_get_blogs_query')) {
    function svlti_get_blogs_query(array $category_slugs = [], int $per_page = 9, int $paged = 1)
    {
        $args = [
            'post_type'      => SVLTI_BLOG_POST_TYPE,
            'post_status'    => 'publish',
            'posts_per_page' => $per_page,
            'paged'          => max(1, $paged),
        ];

        $filtered = array_filter($category_slugs, fn($s) => $s !== '' && $s !== 'all');

        if (!empty($filtered)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => SVLTI_BLOG_CATEGORY,
                    'field'    => 'slug',
                    'terms'    => array_values($filtered),
                    'operator' => 'IN',
                ],
            ];
        }

        return new WP_Query($args);
    }
}

if (!function_exists('svlti_blog_card_data')) {
    function svlti_blog_card_data(int $post_id): array
    {
        // ACF fields
        $blog_title = get_the_title($post_id);
        $blog_content = get_post_field('post_content', $post_id);

        // data for author
        // $author_id = get_post_field('post_author', $post_id);
        // $author_name = get_the_author_meta('display_name', $author_id);
        $author_name = get_post_field('author', $post_id);

        $post_date = get_the_date('M j, Y', $post_id);


        // blog categories
        $categories = get_the_terms($post_id, SVLTI_BLOG_CATEGORY);
        if (!is_array($categories) || is_wp_error($categories)) {
            $categories = [];
        }

        return [
            'title'      => $blog_title,
            'content'    => $blog_content,
            'author_name'=> $author_name,
            'date'       => $post_date,
            'categories' => $categories,
            'permalink'  => get_permalink($post_id),
            'has_thumb'  => has_post_thumbnail($post_id),
            'thumb_html' => get_the_post_thumbnail($post_id, 'large', [
                'alt'   => esc_attr($blog_title),
                'class' => 'w-full h-full object-cover',
            ]),
        ];
    }
}

// Current filter: one category slug (chips). Empty or 'all' = no filter.
$current_category = isset($_GET['category']) && !is_array($_GET['category'])
    ? sanitize_title(wp_unslash($_GET['category']))
    : '';
if ($current_category === 'all') {
    $current_category = '';
}
$current_categories = $current_category !== '' ? [$current_category] : [];

$category_terms = get_terms([
    'taxonomy'   => SVLTI_BLOG_CATEGORY,
    'hide_empty' => true,
]);
if (is_wp_error($category_terms)) {
    $category_terms = [];
}

$paged = max(1, (int) get_query_var('paged', 1), isset($_GET['paged']) && is_scalar($_GET['paged']) ? absint(wp_unslash($_GET['paged'])) : 1);
$blogs_q = svlti_get_blogs_query($current_categories, 9, $paged);

$base_url   = remove_query_arg(['paged', 'category']);
$chip_url   = function (string $slug) use ($base_url) {
    return $slug === '' ? $base_url : add_query_arg('category', $slug, $base_url);
};
$chip_class = function (bool $active) {
    return 'inline-flex items-center px-4 py-2 rounded-full text-sm font-medium border no-underline '
        . ($active ? 'bg-[#207860] text-white border-[#207860]' : 'bg-white text-dark-green border-dark-green hover:bg-gray-50');
};
?>

<!-- wp:group {"className":"w-full py-8"} -->
<div class="wp-block-group w-full py-8">

    <!-- wp:html -->
    <?php if (!empty($category_terms)) : ?>
        <nav class="flex flex-wrap gap-2 mb-8" aria-label="News categories">
            <a href="<?= esc_url($chip_url('')) ?>" class="<?= esc_attr($chip_class($current_category === '')) ?>"
                <?php if ($current_category === '') : ?>aria-current="true"<?php endif; ?>>All</a>
            <?php foreach ($category_terms as $term) : ?>
                <a href="<?= esc_url($chip_url($term->slug)) ?>"
                    class="<?= esc_attr($chip_class($current_category === $term->slug)) ?>"
                    <?php if ($current_category === $term->slug) : ?>aria-current="true"<?php endif; ?>><?= esc_html($term->name) ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
    <!-- /wp:html -->

    <!-- wp:group {"className":"grid grid-cols-1 md:grid-cols-3 gap-6 reveal-stagger"} -->
    <div class="wp-block-group grid grid-cols-1 md:grid-cols-3 gap-6 reveal-stagger">

        <!-- wp:html -->
        <?php if ($blogs_q->have_posts()): ?>
            <?php while ($blogs_q->have_posts()):
                $blogs_q->the_post();
                $post_id = get_the_ID();
                $c = svlti_blog_card_data($post_id);
                ?>
                <div class="svlti-card bg-white rounded-lg border border-gray-200 overflow-hidden flex flex-col h-full">

                    <figure class="svlti-card__media wp-block-image size-large overflow-hidden">
                        <?php if ($c['has_thumb']): ?>
                            <?= svlti_kses_image($c['thumb_html']) ?>
                        <?php else: ?>
                            <div class="svlti-card__placeholder" aria-hidden="true"></div>
                        <?php endif; ?>
                    </figure>

                    <div class="p-6 flex flex-col flex-1">

                        <h2 class="text-xl font-bold text-gray-900 mb-3">
                            <?= esc_html($c['title']) ?>
                        </h2>

                        <?php if (!empty($c['categories'])): ?>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <?php foreach ($c['categories'] as $term): ?>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs text-dark-green font-medium border border-dark-green">
                                        <?= esc_html($term->name) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="mt-auto pt-6">
                            <div class="flex items-center gap-2 mb-4 text-xs font-bold tracking-widest uppercase">
                                <?php if (!empty($c['author_name'])): ?>
                                    <span class="text-[#207860]">
                                        <?= esc_html($c['author_name']) ?>
                                    </span>
                                    <span class="text-gray-300">|</span>
                                <?php endif; ?>
                                <span class="text-gray-500">
                                    <?= esc_html($c['date']) ?>
                                </span>
                            </div>
                            <a href="<?= esc_url($c['permalink']) ?>"
                                class="svlti-card__link svlti-btn svlti-btn--secondary svlti-btn--sm svlti-btn--block">
                                Read article
                            </a>
                        </div>

                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        <?php else: ?>
            <?php
            if (!empty($current_categories)) {
                echo svlti_empty_state('No news posts in this category yet.', $base_url, 'Show all news', 'md:col-span-3'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
            } else {
                $events_url = svlti_page_url('resources/events');
                echo svlti_empty_state('No news posts yet. Please check back soon.', $events_url !== '' ? $events_url : home_url('/'), $events_url !== '' ? 'See upcoming events' : 'Go to the home page', 'md:col-span-3'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
            }
            ?>
        <?php endif; ?>
        <!-- /wp:html -->

    </div>
    <!-- /wp:group -->

    <!-- wp:html -->
    <?php
    $total_pages = (int) $blogs_q->max_num_pages;
    if ($total_pages > 1) :
        $pbase = remove_query_arg('paged');
        $pbase .= (strpos($pbase, '?') === false ? '?' : '&') . 'paged=%#%';
        echo '<nav class="svlti-pagination mt-10 flex flex-wrap gap-2 justify-center" aria-label="News pages">';
        echo wp_kses_post(paginate_links([
            'base'      => $pbase,
            'format'    => '',
            'current'   => $paged,
            'total'     => $total_pages,
            'prev_text' => 'Previous',
            'next_text' => 'Next',
        ]));
        echo '</nav>';
    endif;
    ?>
    <!-- /wp:html -->

</div>
<!-- /wp:group -->
