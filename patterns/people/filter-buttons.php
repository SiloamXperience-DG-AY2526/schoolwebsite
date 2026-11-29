<?php
/**
 * Title: Filter Buttons
 * Slug: svlti/filter-buttons
 */

defined('ABSPATH') || exit;

wp_enqueue_script('svlti-pill-filter'); // category pills (assets/js/pill-filter.js)
?>

<!-- wp:html -->
<div class="svlti-joinus-filter mb-12">
    <div class="grid grid-cols-3 gap-4 w-full" role="group" aria-label="Filter volunteer categories">

        <?php
        $categories = [
            ['label' => 'Teaching', 'value' => 'teaching'],
            ['label' => 'Mentoring', 'value' => 'mentoring'],
            ['label' => 'Admin', 'value' => 'admin'],
            ['label' => 'Fundraising', 'value' => 'fundraising'],
            ['label' => 'Events', 'value' => 'events'],
            ['label' => 'All Categories', 'value' => 'all'],
        ];
        foreach ($categories as $cat): ?>
            <button type="button"
                class="svlti-filter-pill wp-block-button__link wp-element-button filter-button w-full <?= esc_attr($cat['value'] === 'all' ? 'is-active' : '') ?>"
                data-svlti-pill-filter="<?= esc_attr($cat['value']) ?>"
                aria-pressed="<?= esc_attr($cat['value'] === 'all' ? 'true' : 'false') ?>">
                <?= esc_html($cat['label']) ?>
            </button>
        <?php endforeach; ?>

    </div>
</div>

<style>
    .svlti-filter-pill {
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }

    .svlti-filter-pill.is-active {
        background-color: #247565 !important;
        border-color: #247565 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(43, 140, 119, 0.25);
    }
</style>

<!-- /wp:html -->