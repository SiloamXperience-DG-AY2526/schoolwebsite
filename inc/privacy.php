<?php
/**
 * Privacy helpers.
 *
 * - [svlti_privacy_link]: footer link to the privacy policy page chosen in Settings > Privacy.
 *   Prints nothing until a published page is chosen; the theme never writes legal text itself.
 * - svlti_embed_privacy_note(): the short note staff write in SVLTI Settings > Forms, shown under
 *   Google Form and Google Maps embeds. Hidden when empty.
 * - YouTube embeds (embed block, oEmbed, pasted iframes) use youtube-nocookie.com.
 */

defined('ABSPATH') || exit;

function svlti_privacy_link_shortcode(): string
{
    if (!function_exists('get_the_privacy_policy_link')) {
        return '';
    }
    $link = get_the_privacy_policy_link('<span class="svlti-privacy-link">', '</span>');
    return is_string($link) ? $link : '';
}
add_shortcode('svlti_privacy_link', 'svlti_privacy_link_shortcode');

/** HTML for the embed privacy note, or '' when SVLTI Settings has none. */
function svlti_embed_privacy_note(string $class = 'mt-3 text-sm text-neutral-120'): string
{
    if (!function_exists('svlti_setting') || !svlti_has_setting('embed_privacy_note')) {
        return '';
    }
    $note = nl2br(esc_html(svlti_setting('embed_privacy_note')));
    $policy = function_exists('get_privacy_policy_url') ? get_privacy_policy_url() : '';
    if ($policy !== '') {
        $note .= ' <a class="underline" href="' . esc_url($policy) . '">' . esc_html__('Privacy policy', 'svlti') . '</a>';
    }
    return '<p class="svlti-embed-privacy ' . esc_attr($class) . '">' . $note . '</p>';
}

/** Rewrite youtube.com / youtu.be embed iframes in an HTML string to youtube-nocookie.com. */
function svlti_youtube_nocookie(string $html): string
{
    if (stripos($html, 'youtu') === false) {
        return $html;
    }
    return (string) preg_replace(
        '#(<iframe[^>]+src=["\'])https?://(?:www\.)?(?:youtube\.com|youtu\.be)/embed/#i',
        '$1https://www.youtube-nocookie.com/embed/',
        $html
    );
}

add_filter('embed_oembed_html', 'svlti_youtube_nocookie', 20);
add_filter('render_block_core/embed', 'svlti_youtube_nocookie', 20);
add_filter('render_block_core/html', 'svlti_youtube_nocookie', 20);
add_filter('the_content', 'svlti_youtube_nocookie', 20);
