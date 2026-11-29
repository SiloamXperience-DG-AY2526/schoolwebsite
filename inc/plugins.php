<?php
/**
 * Plugin resilience.
 *
 * - svlti_field(): read a custom field through ACF when it is active, or straight from
 *   post meta when it is not, so the site never fatals if ACF is deactivated.
 * - An admin notice names required (ACF) and recommended (Rank Math, Site Kit) plugins
 *   that are not active.
 */

defined('ABSPATH') || exit;

/**
 * Safe replacement for ACF's get_field(). Use this everywhere instead of get_field().
 *
 * @param string          $name    Field name.
 * @param int|string|null $post_id Post ID (default: current post). ACF ids such as
 *                                 'option' only work while ACF is active.
 * @param bool            $format  Apply ACF formatting (ignored without ACF).
 * @return mixed Field value, or null when it cannot be read.
 */
function svlti_field($name, $post_id = null, $format = true)
{
    if (function_exists('get_field')) {
        return get_field($name, $post_id ?? false, $format);
    }
    if (null === $post_id) {
        $post_id = get_the_ID();
    }
    if (!is_numeric($post_id) || (int) $post_id <= 0) {
        return null;
    }
    $value = get_post_meta((int) $post_id, (string) $name, true);
    return '' === $value ? null : $value;
}

/** Plugins the theme needs or recommends: label => [is_active, is_required]. */
function svlti_plugin_status(): array
{
    return [
        'Advanced Custom Fields' => [function_exists('get_field'), true],
        'Rank Math SEO'          => [defined('RANK_MATH_VERSION') || class_exists('RankMath'), false],
        'Site Kit by Google'     => [defined('GOOGLESITEKIT_VERSION'), false],
    ];
}

function svlti_missing_plugins_notice(): void
{
    if (!current_user_can('activate_plugins')) {
        return;
    }
    $required    = [];
    $recommended = [];
    foreach (svlti_plugin_status() as $label => $status) {
        if ($status[0]) {
            continue;
        }
        if ($status[1]) {
            $required[] = $label;
        } else {
            $recommended[] = $label;
        }
    }

    // Recommended plugins are only mentioned on the Dashboard, Plugins and Themes screens.
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen && !in_array($screen->id, ['dashboard', 'plugins', 'themes'], true)) {
        $recommended = [];
    }

    $notices = [];
    if ($required) {
        $notices['error'] = sprintf(
            /* translators: %s: plugin names */
            __('Required plugin not active: %s. Some course, event, team and fee details may not show correctly until it is installed and activated.', 'svlti'),
            implode(', ', $required)
        );
    }
    if ($recommended) {
        $notices['warning'] = sprintf(
            /* translators: %s: plugin names */
            __('Recommended plugins not active: %s.', 'svlti'),
            implode(', ', $recommended)
        );
    }

    foreach ($notices as $type => $message) {
        printf(
            '<div class="notice notice-%1$s"><p><strong>%2$s</strong> %3$s <a href="%4$s">%5$s</a></p></div>',
            esc_attr($type),
            esc_html__('SVLTI theme:', 'svlti'),
            esc_html($message),
            esc_url(admin_url('plugins.php')),
            esc_html__('Go to Plugins', 'svlti')
        );
    }
}
add_action('admin_notices', 'svlti_missing_plugins_notice');
