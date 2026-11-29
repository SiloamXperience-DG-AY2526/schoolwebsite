<?php
/**
 * Motion layer: sets html.js before first paint and loads assets/js/motion.js.
 *
 * The head snippet adds the "js" class only when the visitor has not asked for reduced motion
 * and the browser has IntersectionObserver. CSS (end of custom.css) hides [data-reveal] content
 * only under html.js, so with JS off or reduced motion everything shows at once.
 */

defined('ABSPATH') || exit;

function svlti_motion_head_flag(): void
{
  if (is_admin()) {
    return;
  }
  echo "<script>(function(d){if('IntersectionObserver' in window&&!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)){d.classList.add('js');}})(document.documentElement);</script>\n";
}
add_action('wp_head', 'svlti_motion_head_flag', 0);

function svlti_motion_script(): void
{
  wp_enqueue_script(
    'svlti-motion',
    get_template_directory_uri() . '/assets/js/motion.js',
    array(),
    filemtime(get_template_directory() . '/assets/js/motion.js'),
    array('in_footer' => true, 'strategy' => 'defer')
  );
}
add_action('wp_enqueue_scripts', 'svlti_motion_script');
