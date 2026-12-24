<?php
/**
 * Security hardening for the public site.
 *
 * - Response headers: nosniff, Referrer-Policy, Permissions-Policy, X-Frame-Options and a
 *   Content-Security-Policy in REPORT-ONLY mode (it logs violations in the browser console
 *   but blocks nothing). Front end only: never sent in wp-admin, the block editor, the
 *   Customizer preview or REST responses.
 * - Information leaks: no WordPress version in the page, XML-RPC off, the REST users
 *   endpoint and the users sitemap are closed to anonymous visitors, and ?author=N
 *   enumeration redirects to the home page.
 *
 * To allow another external service in the CSP, add its host with the
 * `svlti_csp_directives` filter (or edit svlti_csp_directives() below).
 */

defined('ABSPATH') || exit;

/* ------------------------------------------------------------ Headers */

/**
 * CSP directives. Hosts cover what the theme loads: Google Forms (embedded registration
 * forms), Google Maps (contact page), Google Translate (language switcher), YouTube
 * (privacy-enhanced embeds) and Google Site Kit / Analytics if that plugin is enabled.
 * 'unsafe-inline' is needed because WordPress core prints inline scripts and styles.
 */
function svlti_csp_directives(): array
{
    $translate = 'https://translate.google.com https://translate.googleapis.com https://translate-pa.googleapis.com https://www.gstatic.com';
    $analytics = 'https://www.googletagmanager.com https://www.google-analytics.com https://*.google-analytics.com https://*.analytics.google.com';

    $directives = [
        'default-src'     => "'self'",
        'script-src'      => "'self' 'unsafe-inline' {$translate} {$analytics} https://challenges.cloudflare.com",
        'style-src'       => "'self' 'unsafe-inline' https://translate.googleapis.com https://www.gstatic.com",
        'img-src'         => "'self' data: blob: https:",
        'font-src'        => "'self' data:",
        'connect-src'     => "'self' https://translate.googleapis.com https://translate-pa.googleapis.com {$analytics}",
        'frame-src'       => "'self' https://docs.google.com https://www.google.com https://maps.google.com https://www.youtube-nocookie.com https://translate.google.com https://challenges.cloudflare.com",
        'media-src'       => "'self'",
        'form-action'     => "'self' https://docs.google.com",
        'object-src'      => "'none'",
        'base-uri'        => "'self'",
        'frame-ancestors' => "'self'",
    ];

    return (array) apply_filters('svlti_csp_directives', $directives);
}

function svlti_csp_header_value(): string
{
    $parts = [];
    foreach (svlti_csp_directives() as $name => $value) {
        // Header values must not contain line breaks.
        $parts[] = trim(preg_replace('/[\r\n]+/', ' ', $name . ' ' . $value));
    }
    return implode('; ', $parts);
}

/** True for requests where the hardening headers must stay off. */
function svlti_skip_security_headers(): bool
{
    return is_admin()
        || (function_exists('is_customize_preview') && is_customize_preview())
        || (defined('REST_REQUEST') && REST_REQUEST)
        || wp_doing_ajax()
        || headers_sent();
}

function svlti_send_security_headers(): void
{
    if (svlti_skip_security_headers()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header('Permissions-Policy: accelerometer=(), autoplay=(), camera=(), display-capture=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), midi=(), payment=(), usb=()');
    header('Content-Security-Policy-Report-Only: ' . svlti_csp_header_value());
    header('X-Permitted-Cross-Domain-Policies: none');
    // Pop-ups we open (Google Forms, maps) keep working; other windows cannot reach this one.
    header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
    // HSTS only over HTTPS, so a plain-HTTP test server is never locked out. Off with the filter.
    if (is_ssl() && apply_filters('svlti_send_hsts', true)) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}
add_action('send_headers', 'svlti_send_security_headers');

/* ------------------------------------------------- Code editors */

// No theme or plugin file editor in WP Admin, even for admins (same effect as DISALLOW_FILE_EDIT).
// A stolen admin login then cannot write PHP to the server. Change code through GitHub instead.
add_filter('map_meta_cap', function ($caps, $cap) {
    if (in_array($cap, ['edit_files', 'edit_themes', 'edit_plugins'], true)) {
        return ['do_not_allow'];
    }
    return $caps;
}, 10, 2);

/* ------------------------------------------------- Information leaks */

// No WordPress version in the page head or feeds.
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

// XML-RPC off (the site uses none of it), and no pingback/RSD discovery.
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array');
remove_action('wp_head', 'rsd_link');

/**
 * Answer xmlrpc.php with 403 instead of the (otherwise still listed) system.* methods.
 * A plugin that genuinely needs XML-RPC can re-enable it with the `svlti_allow_xmlrpc` filter.
 */
function svlti_block_xmlrpc_endpoint(): void
{
    if (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST && !apply_filters('svlti_allow_xmlrpc', false)) {
        status_header(403);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'XML-RPC is disabled on this site.';
        exit;
    }
}
add_action('init', 'svlti_block_xmlrpc_endpoint', 0);

function svlti_remove_pingback_header($headers)
{
    unset($headers['X-Pingback']);
    return $headers;
}
add_filter('wp_headers', 'svlti_remove_pingback_header');

/**
 * REST: anonymous visitors cannot list or read users (/wp/v2/users). Logged-in staff
 * keep it, because the block editor needs it.
 */
function svlti_rest_block_anonymous_users($result, $server, $request)
{
    if (null !== $result || is_user_logged_in()) {
        return $result;
    }
    $route = untrailingslashit((string) $request->get_route());
    if (0 === strpos($route, '/wp/v2/users')) {
        return new WP_Error(
            'rest_user_cannot_view',
            __('Sorry, you are not allowed to list users.', 'svlti'),
            ['status' => rest_authorization_required_code()]
        );
    }
    return $result;
}
add_filter('rest_pre_dispatch', 'svlti_rest_block_anonymous_users', 10, 3);

/** The core users sitemap lists every author's login slug: leave it out. */
function svlti_remove_users_sitemap($provider, $name)
{
    return 'users' === $name ? false : $provider;
}
add_filter('wp_sitemaps_add_provider', 'svlti_remove_users_sitemap', 10, 2);

/** ?author=N (user ID enumeration) sends anonymous visitors to the home page. */
function svlti_block_author_enumeration(): void
{
    if (is_user_logged_in() || !isset($_GET['author'])) {
        return;
    }
    wp_safe_redirect(home_url('/'), 301);
    exit;
}
// Priority 0: before redirect_canonical() turns ?author=1 into /author/<login>/.
add_action('template_redirect', 'svlti_block_author_enumeration', 0);

/**
 * Same login error for a wrong username, wrong email and wrong password, so the login form
 * cannot be used to discover account names. Other messages (empty field, expired reset
 * link, logged out) are left as they are so staff still get useful guidance.
 */
function svlti_generic_login_error($user)
{
    if (!is_wp_error($user)) {
        return $user;
    }
    $codes = array_intersect($user->get_error_codes(), ['invalid_username', 'invalid_email', 'incorrect_password']);
    if (!$codes) {
        return $user;
    }
    return new WP_Error('svlti_invalid_login', esc_html__('The username or password is incorrect.', 'svlti'));
}
add_filter('authenticate', 'svlti_generic_login_error', 100);
add_filter('shake_error_codes', function ($codes) {
    $codes[] = 'svlti_invalid_login';
    return $codes;
});
