<?php
/**
 * Title: Courses Grid (Pillar Filters + Cards)
 * Slug: svlti/courses-grid
 * Categories: featured, courses
 */

defined('ABSPATH') || exit;


const SVLTI_COURSE_POST_TYPE = 'course';
const SVLTI_PILLAR_TAXONOMY = 'course-pillar';

if (!function_exists('svlti_get_courses_query')) {
    function svlti_get_courses_query(array $pillar_slugs = [], int $per_page = 9, string $keyword = '', string $mode = '', array $duration = [], int $page = 1)
    {
        $args = [
            'post_type' => SVLTI_COURSE_POST_TYPE,
            'post_status' => 'publish',
            'posts_per_page' => $per_page,
            'paged' => $page,
            's' => $keyword,
        ];

        $filtered = array_filter($pillar_slugs, fn($s) => $s !== '' && $s !== 'all');

        if (!empty($filtered)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => SVLTI_PILLAR_TAXONOMY,
                    'field' => 'slug',
                    'terms' => array_values($filtered),
                    'operator' => 'IN',
                ],
            ];
        }

        if ($mode !== '') {
            $args['meta_query'][] = ['key' => 'learning_mode', 'value' => $mode];
        }
        if ($duration) {
            $args['meta_query'][] = ['key' => 'duration_pt_1', 'value' => $duration[0], 'type' => 'DECIMAL(16,4)'];
            $args['meta_query'][] = ['key' => 'duration_pt_2', 'value' => $duration[1]];
        }

        return new WP_Query($args);
    }
}

if (!function_exists('svlti_course_card_data')) {
    function svlti_course_card_data(int $post_id): array
    {
        $course_title = get_the_title($post_id);
        $cert = svlti_field('certification', $post_id);
        $acf_excerpt = svlti_field('excerpt', $post_id);
        $prereq = svlti_field('prerequisites', $post_id);

        $dur_val = svlti_field('duration_pt_1', $post_id);
        $dur_unit = svlti_field('duration_pt_2', $post_id);
        $learning_mode = svlti_field('learning_mode', $post_id);
        $assessment = svlti_field('assessment_type', $post_id);

        $pillars = get_the_terms($post_id, SVLTI_PILLAR_TAXONOMY);
        $pillars_text = '';
        if (is_array($pillars) && !is_wp_error($pillars)) {
            $pillars_text = implode(', ', wp_list_pluck($pillars, 'name'));
        }

        return [
            'title' => $course_title,
            'pillars' => $pillars_text,
            'certification' => $cert,
            'excerpt' => $acf_excerpt,
            'prereq' => $prereq,
            'duration' => trim((string) $dur_val . ' ' . (string) $dur_unit),
            'learning_mode' => $learning_mode,
            'assessment' => $assessment,
            'permalink' => get_permalink($post_id),
            'has_thumb' => has_post_thumbnail($post_id),
            'thumb_html' => get_the_post_thumbnail($post_id, 'large', [
                'alt' => esc_attr($course_title),
                'class' => 'w-full h-auto object-cover',
            ]),
        ];
    }
}

// Current filter — now supports multiple pillars via pillar[] array
$raw_pillars = isset($_GET['pillar']) ? wp_unslash($_GET['pillar']) : [];
if (!is_array($raw_pillars)) {
    $raw_pillars = [$raw_pillars];
}
$current_pillars = array_map('sanitize_title', array_filter($raw_pillars, 'is_string'));
$current_pillars = array_filter($current_pillars, fn($s) => $s !== '' && $s !== 'all');
$current_pillars = array_values($current_pillars);

// Pillar terms for filter
$pillar_terms = get_terms([
    'taxonomy' => SVLTI_PILLAR_TAXONOMY,
    'hide_empty' => false,
]);

// Keep the page selector as a form field: GET submissions replace the action's query string.
$catalogue_url = get_permalink(get_queried_object_id());
$catalogue_args = [];
parse_str((string) wp_parse_url($catalogue_url, PHP_URL_QUERY), $catalogue_args);
$form_action = explode('?', $catalogue_url, 2)[0];

$read_filter = static function (string $key): string {
    return isset($_GET[$key]) && is_string($_GET[$key])
        ? sanitize_text_field(wp_unslash($_GET[$key]))
        : '';
};
$keyword = $read_filter('course_search');
$mode_options = ['In Person', 'Online', 'Hybrid'];
$mode = $read_filter('course_mode');
$mode = in_array($mode, $mode_options, true) ? $mode : '';

// Offer exact durations from published courses, retaining their stored units.
global $wpdb;
$duration_rows = $wpdb->get_results($wpdb->prepare(
    "SELECT DISTINCT amount.meta_value AS amount, unit.meta_value AS unit
    FROM {$wpdb->posts} AS course
    INNER JOIN {$wpdb->postmeta} AS amount ON amount.post_id = course.ID AND amount.meta_key = %s
    INNER JOIN {$wpdb->postmeta} AS unit ON unit.post_id = course.ID AND unit.meta_key = %s
    WHERE course.post_type = %s AND course.post_status = %s",
    'duration_pt_1', 'duration_pt_2', SVLTI_COURSE_POST_TYPE, 'publish'
));
$duration_options = [];
foreach ($duration_rows as $row) {
    if (is_numeric($row->amount) && (float) $row->amount > 0 && $row->unit !== '') {
        $duration_options[$row->amount . ' ' . $row->unit] = [$row->amount, $row->unit];
    }
}
uksort($duration_options, 'strnatcasecmp');
$duration_filter = $read_filter('course_duration');
$duration = $duration_options[$duration_filter] ?? [];
$page = max(1, absint($read_filter('course_page')));
$courses_q = svlti_get_courses_query($current_pillars, 9, $keyword, $mode, $duration, $page);
$page_args = array_filter([
    'pillar' => $current_pillars,
    'course_search' => $keyword,
    'course_mode' => $mode,
    'course_duration' => $duration ? $duration_filter : '',
], static fn($value) => $value !== '' && $value !== []);

// Button label: Filters, plus how many are active.
$active_filters = count($current_pillars) + ($mode !== '' ? 1 : 0) + ($duration ? 1 : 0);
$filter_label = $active_filters ? 'Filters (' . $active_filters . ')' : 'Filters';
?>

<!-- wp:group {"className":"w-full py-8"} -->
<div class="wp-block-group w-full py-8">

    <!-- wp:html -->
    <h1 class="text-3xl md:text-4xl font-bold text-[#247565] mb-6">Courses</h1>

    <form id="svlti-courses-filter-form" class="svlti-courses-controls mb-8 w-full" method="get" action="<?= esc_url($form_action) ?>" role="search" aria-label="Search and filter courses">
        <?php foreach ($catalogue_args as $key => $value): ?>
            <?php if (is_scalar($value)): ?>
                <input type="hidden" name="<?= esc_attr($key) ?>" value="<?= esc_attr($value) ?>">
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="svlti-courses-bar">
            <label for="svlti-course-search" class="screen-reader-text">Search courses</label>
            <input id="svlti-course-search" class="svlti-courses-search" type="search" name="course_search"
                value="<?= esc_attr($keyword) ?>" placeholder="Search courses">
            <button type="submit" class="svlti-courses-submit">Search</button>

            <div class="svlti-courses-filter-wrap">
                <button type="button" class="custom-filter-btn px-4 svlti-courses-filter-btn" aria-expanded="false"
                    aria-controls="svlti-courses-filter-panel" id="svlti-courses-filter-btn"
                    onclick="svltiCoursesToggleFilter(this)">
                    <?= esc_html($filter_label) ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        style="width:14px;height:14px;margin-left:8px;transition:transform 0.2s;" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                            clip-rule="evenodd" />
                    </svg>
                </button>

                <div id="svlti-courses-filter-panel" class="svlti-filter-dropdown hidden">
                    <div class="svlti-filter-fields">
                        <label for="svlti-course-duration">Duration</label>
                        <select id="svlti-course-duration" name="course_duration">
                            <option value="">Any duration</option>
                            <?php foreach (array_keys($duration_options) as $label): ?>
                                <option value="<?= esc_attr($label) ?>" <?php selected($duration_filter, $label); ?>><?= esc_html($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="svlti-course-mode">Mode</label>
                        <select id="svlti-course-mode" name="course_mode">
                            <option value="">Any mode</option>
                            <?php foreach ($mode_options as $option): ?>
                                <option value="<?= esc_attr($option) ?>" <?php selected($mode, $option); ?>><?= esc_html($option) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <fieldset class="svlti-filter-subjects">
                        <legend>Subject area</legend>
                        <label class="svlti-filter-item">
                            <input type="checkbox" name="svlti_all_pillars" id="svlti-pillar-all" value="1"
                                onchange="svltiCoursesSelectAll(this)" <?php checked(empty($current_pillars)); ?>>
                            <span>All subject areas</span>
                        </label>
                        <?php if (!is_wp_error($pillar_terms) && !empty($pillar_terms)): ?>
                            <?php foreach ($pillar_terms as $term):
                                $checked = in_array($term->slug, $current_pillars, true);
                                ?>
                                <label class="svlti-filter-item">
                                    <input type="checkbox" name="pillar[]" value="<?= esc_attr($term->slug) ?>"
                                        onchange="svltICoursesCatChange(this)" <?php checked($checked); ?>>
                                    <span><?= esc_html($term->name) ?></span>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </fieldset>

                    <div class="svlti-filter-actions">
                        <button type="submit" class="svlti-filter-apply">Apply</button>
                        <a href="<?= esc_url($catalogue_url) ?>" class="svlti-filter-clear">Clear</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- /wp:html -->


    <!-- wp:group {"className":"grid grid-cols-1 md:grid-cols-3 gap-6"} -->
    <div class="wp-block-group grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- wp:html -->
        <?php if ($courses_q->have_posts()): ?>
            <?php while ($courses_q->have_posts()):
                $courses_q->the_post();
                $post_id = get_the_ID();
                $c = svlti_course_card_data($post_id);
                ?>
                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden flex flex-col h-full">

                    <figure class="wp-block-image size-large h-full overflow-hidden">
                        <?php if ($c['has_thumb']): ?>
                            <?= svlti_kses_image($c['thumb_html']) ?>
                        <?php else: ?>
                            <div class="w-full" style="height:220px; background:#f3f4f6;"></div>
                        <?php endif; ?>
                    </figure>

                    <div class="p-6 flex flex-col h-full">

                        <p class="mb-3"><?= wp_kses_post(svlti_course_status_badge($post_id)) ?></p>

                        <h2 class="text-xl font-bold text-gray-900 mb-3">
                            <?= esc_html($c['title']) ?>
                        </h2>

                        <?php if ($c['pillars']): ?>
                            <p class="text-sm text-gray-600 mb-3">
                                <strong>Pillars:</strong> <span><?= esc_html($c['pillars']) ?></span>
                            </p>
                        <?php endif; ?>

                        <?php if ($c['certification']): ?>
                            <div class="flex items-start text-sm text-gray-600 mb-3">
                                <svg class="w-4 h-4 mt-0.5 mr-2 text-yellow-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill="currentColor"
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span><?= esc_html($c['certification']) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($c['excerpt']): ?>
                            <div class="flex items-start text-sm text-gray-600 mb-4">
                                <svg class="w-4 h-4 mt-0.5 mr-2 text-blue-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span><?= esc_html($c['excerpt']) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($c['prereq']): ?>
                            <p class="text-sm text-gray-600 mb-5">
                                <strong>Prerequisites:</strong> <?= esc_html($c['prereq']) ?>
                            </p>
                        <?php endif; ?>

                        <div class="grid grid-cols-3 gap-2 text-xs text-gray-600 mb-5">

                            <div class="flex flex-col items-center text-center">
                                <svg class="w-5 h-5 mb-1 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="font-medium"><?= esc_html($c['duration'] ?: '—') ?></span>
                            </div>

                            <div class="flex flex-col items-center text-center">
                                <svg class="w-5 h-5 mb-1 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span class="font-medium"><?= esc_html($c['learning_mode'] ?: '—') ?></span>
                            </div>

                            <div class="flex flex-col items-center text-center">
                                <svg class="w-5 h-5 mb-1 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span class="font-medium"><?= esc_html($c['assessment'] ?: '—') ?></span>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <a href="<?= esc_url($c['permalink']) ?>"
                                class="block text-center bg-[#247565] text-white text-sm font-medium rounded-md py-2 hover:bg-[#1a604d] transition-colors">
                                View course details
                            </a>
                        </div>

                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata(); ?>
        <?php else: ?>
            <p class="text-sm opacity-70">No courses found.</p>
        <?php endif; ?>
        <!-- /wp:html -->

    </div>
    <!-- /wp:group -->

    <?php if ($courses_q->max_num_pages > 1 || $page > 1): ?>
        <nav class="flex gap-4 mt-6" aria-label="Course catalogue pages">
            <?php if ($page > 1): ?>
                <a href="<?= esc_url(add_query_arg(array_merge($page_args, ['course_page' => $page - 1]), $catalogue_url)) ?>">Previous</a>
            <?php endif; ?>
            <?php if ($page < $courses_q->max_num_pages): ?>
                <a href="<?= esc_url(add_query_arg(array_merge($page_args, ['course_page' => $page + 1]), $catalogue_url)) ?>">Next</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</div>
<!-- /wp:group -->

<script>
    (function () {
        function panelParts() {
            return {
                panel: document.getElementById('svlti-courses-filter-panel'),
                btn: document.getElementById('svlti-courses-filter-btn')
            };
        }

        function setOpen(open, returnFocus) {
            var p = panelParts();
            if (!p.panel || !p.btn) return;
            p.panel.classList.toggle('hidden', !open);
            p.btn.setAttribute('aria-expanded', String(open));
            var svg = p.btn.querySelector('svg');
            if (svg) svg.style.transform = open ? 'rotate(180deg)' : '';
            if (!open && returnFocus) p.btn.focus();
        }

        window.svltiCoursesToggleFilter = function (btn) {
            setOpen(btn.getAttribute('aria-expanded') !== 'true', false);
        };

        window.svltiCoursesSelectAll = function (allBox) {
            if (allBox.checked) {
                document.querySelectorAll('#svlti-courses-filter-form input[name="pillar[]"]')
                    .forEach(function (cb) { cb.checked = false; });
            } else if (!document.querySelector('#svlti-courses-filter-form input[name="pillar[]"]:checked')) {
                allBox.checked = true;
            }
        };

        window.svltICoursesCatChange = function (cb) {
            var allBox = document.getElementById('svlti-pillar-all');
            if (!allBox) return;
            if (cb.checked) {
                allBox.checked = false;
            } else if (document.querySelectorAll('#svlti-courses-filter-form input[name="pillar[]"]:checked').length === 0) {
                allBox.checked = true;
            }
        };

        // Escape closes the dropdown and puts focus back on its button.
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            var p = panelParts();
            if (p.panel && !p.panel.classList.contains('hidden')) {
                e.preventDefault();
                setOpen(false, true);
            }
        });

        // Clicking outside closes it.
        document.addEventListener('click', function (e) {
            var wrap = document.querySelector('.svlti-courses-filter-wrap');
            if (wrap && !wrap.contains(e.target)) setOpen(false, false);
        });
    })();
</script>

