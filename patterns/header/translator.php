<?php
/**
 * Title: Translate Button
 * Slug: svlti/translate-button
 *
 * Language list: SVLTI Settings > Languages. Hidden while that list is empty.
 */

defined('ABSPATH') || exit;
echo svlti_render_language_switcher(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the helper.
