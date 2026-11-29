<?php

/**
 * Title: Highlight Buttons
 * Slug: svlti/highlight-buttons
 */

defined('ABSPATH') || exit;

wp_enqueue_script('svlti-filter-dropdown'); // filter panel (assets/js/filter-dropdown.js)
?>

<!-- wp:html -->
<div class="flex justify-end mb-12">
    <?php
    $buttons = [
        ['title' => 'Reflections',       'url' => '/blog/highlights/reflections'],
        ['title' => 'Student Projects',  'url' => '/blog/highlights/student-projects'],
        ['title' => 'Community Service', 'url' => '/blog/highlights/community-service'],
        ['title' => 'Learning Journeys', 'url' => '/blog/highlights/learning-journeys'],
    ];

    // Determine which items are currently selected (multi-select via ?highlight[]=slug)
    $raw_hl = isset($_GET['highlight']) ? wp_unslash($_GET['highlight']) : [];
    if (!is_array($raw_hl)) {
        $raw_hl = [$raw_hl];
    }
    $allowed_hl = array_map(fn($b) => sanitize_title($b['title']), $buttons);
    $selected_slugs = array_values(array_intersect($allowed_hl, array_map('sanitize_title', array_filter($raw_hl, 'is_scalar'))));

    // Build label
    if (empty($selected_slugs)) {
        $hl_label = 'All';
    } elseif (count($selected_slugs) === 1) {
        $match = array_filter($buttons, fn($b) => sanitize_title($b['title']) === $selected_slugs[0]);
        $hl_label = !empty($match) ? reset($match)['title'] : ucfirst($selected_slugs[0]);
    } else {
        $hl_label = count($selected_slugs) . ' filters active';
    }
    ?>

    <div class="svlti-hl-filter-wrap" data-svlti-filter style="position:relative; display:inline-block;">
        <button
            type="button"
            class="custom-filter-btn px-4"
            aria-expanded="false"
            aria-haspopup="true"
            id="svlti-hl-filter-btn"
            aria-controls="svlti-hl-filter-form"
            data-svlti-filter-toggle
        >
            <?= esc_html($hl_label) ?>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:14px;height:14px;margin-left:8px;transition:transform 0.2s;" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
        </button>

        <form
            id="svlti-hl-filter-form"
            method="get"
            action=""
            class="svlti-filter-dropdown hidden"
            data-svlti-filter-panel
            style="
                position: absolute;
                top: calc(100% + 8px);
                right: 0;
                z-index: 9999;
                min-width: 220px;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.13);
                border: 1px solid rgba(0,0,0,0.08);
                padding: 8px 0;
            "
        >
            <!-- All resets selection -->
            <label class="svlti-filter-item" style="display:flex;align-items:center;gap:10px;padding:9px 16px;cursor:pointer;font-size:0.875rem;color:#374151;transition:background 0.15s;">
                <input
                    type="checkbox"
                    name="svlti_hl_all"
                    id="svlti-hl-all"
                    value="1"
                    data-svlti-filter-all
                    <?php checked(empty($selected_slugs)); ?>
                    style="accent-color:#247565;width:15px;height:15px;cursor:pointer;"
                >
                <span style="<?= esc_attr(empty($selected_slugs) ? 'font-weight:600;color:#247565;' : 'font-weight:400;color:inherit;') ?>">All</span>
            </label>

            <div style="height:1px;background:#e5e7eb;margin:4px 0;"></div>

            <?php foreach ($buttons as $button):
                $slug = sanitize_title($button['title']);
                $checked = in_array($slug, $selected_slugs, true);
                ?>
                <label class="svlti-filter-item" style="display:flex;align-items:center;gap:10px;padding:9px 16px;cursor:pointer;font-size:0.875rem;color:#374151;transition:background 0.15s;">
                    <input
                        type="checkbox"
                        name="highlight[]"
                        value="<?= esc_attr($slug) ?>"
                        data-svlti-filter-option
                        <?php checked($checked); ?>
                        style="accent-color:#247565;width:15px;height:15px;cursor:pointer;"
                    >
                    <span style="<?= esc_attr($checked ? 'font-weight:600;color:#247565;' : 'font-weight:400;color:inherit;') ?>"><?= esc_html($button['title']) ?></span>
                </label>
            <?php endforeach; ?>

            <div style="padding:8px 16px 4px;display:flex;gap:8px;">
                <button type="submit" class="svlti-filter-apply">Apply</button>
                <button type="button" class="svlti-filter-clear" data-svlti-filter-clear="highlight">Clear</button>
            </div>
        </form>
    </div>
</div>

<!-- /wp:html -->