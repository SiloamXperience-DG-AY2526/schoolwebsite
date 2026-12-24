<?php
/**
 * SVLTI Settings: one admin page for the values staff supply (contact, donations, forms, milestones, social).
 *
 * Built on the Settings API because free ACF has no options pages. Everything is stored in ONE option
 * (`svlti_settings`, an array). Read it with svlti_setting( 'key' ) / svlti_has_setting( 'key' ), the
 * [svlti_setting key="..."] shortcode, or the `svlti/setting` block binding source.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SVLTI_SETTINGS_OPTION = 'svlti_settings';

/** Field definitions, grouped. type: text | email | url | textarea | shortcode_or_url */
function svlti_settings_fields() {
	return array(
		'contact'    => array(
			'title'  => __( 'Contact', 'svlti' ),
			'help'   => __( 'Shown in the site footer, on the Contact pages and on "Our Location". Leave a box empty to hide that detail.', 'svlti' ),
			'fields' => array(
				'contact_email'   => array( 'label' => __( 'Email address', 'svlti' ), 'type' => 'email', 'help' => __( 'The public email people can write to.', 'svlti' ) ),
				'contact_phone'   => array( 'label' => __( 'Phone number', 'svlti' ), 'type' => 'text', 'help' => __( 'Include the country code, e.g. +855 12 345 678.', 'svlti' ) ),
				'contact_address' => array( 'label' => __( 'Address', 'svlti' ), 'type' => 'textarea', 'help' => __( 'Press Enter to start a new line.', 'svlti' ) ),
				'contact_map_url' => array( 'label' => __( 'Google Maps link', 'svlti' ), 'type' => 'url', 'help' => __( 'In Google Maps click Share, then either "Copy link" or "Embed a map" and paste the link (or the whole embed code). An embed shows a map on the page; a normal link shows a "View on Google Maps" link.', 'svlti' ) ),
			),
		),
		'donations'  => array(
			'title'  => __( 'Donations', 'svlti' ),
			'help'   => __( 'Used on the Donate page. If the payment link is empty, the donate button is hidden.', 'svlti' ),
			'fields' => array(
				'donate_url'          => array( 'label' => __( 'Payment link', 'svlti' ), 'type' => 'url', 'help' => __( 'The web address donors are sent to in order to pay.', 'svlti' ) ),
				'donate_button_label' => array( 'label' => __( 'Payment button label', 'svlti' ), 'type' => 'text', 'help' => __( 'Text on the button, e.g. "Donate now".', 'svlti' ) ),
				'donate_receipt_url'  => array( 'label' => __( 'Receipt request form link', 'svlti' ), 'type' => 'url', 'help' => __( 'Where donors ask for a receipt.', 'svlti' ) ),
				'campaign_brick_url'  => array( 'label' => __( 'Brick by Brick campaign link', 'svlti' ), 'type' => 'url', 'help' => __( 'Each campaign link shows a button on the Donate page. Leave empty to hide it.', 'svlti' ) ),
				'campaign_room_url'   => array( 'label' => __( 'Sponsor A Room campaign link', 'svlti' ), 'type' => 'url' ),
				'campaign_student_url' => array( 'label' => __( 'Support the students campaign link', 'svlti' ), 'type' => 'url' ),
				'gift_levels'         => array( 'label' => __( 'What a gift pays for', 'svlti' ), 'type' => 'textarea', 'help' => __( 'One per line: amount | what it pays for. Example: US$1,000 | One brick in our Brick by Brick campaign. Leave empty to hide the list.', 'svlti' ) ),
				'donate_intro'        => array( 'label' => __( 'Donation introduction', 'svlti' ), 'type' => 'textarea', 'help' => __( 'A short paragraph shown above the donate button.', 'svlti' ) ),
			),
		),
		'forms'      => array(
			'title'  => __( 'Forms', 'svlti' ),
			'help'   => __( 'Leave a form link empty to use the website\'s own form: its entries appear under Form Submissions, for Administrators and SVLTI Form Viewers. If you fill in a link, that form is used instead and its answers are kept there (for example in Google), not on this website.', 'svlti' ),
			'fields' => array(
				'form_general'   => array( 'label' => __( 'General Inquiries form', 'svlti' ), 'type' => 'shortcode_or_url', 'help' => __( 'Either paste a Google Form link (normal or share link) or a form plugin shortcode such as [wpforms id="123"].', 'svlti' ) ),
				'form_volunteer' => array( 'label' => __( 'Volunteer form link', 'svlti' ), 'type' => 'url', 'help' => __( 'A Google Form link, or any web address of the form.', 'svlti' ) ),
				'volunteer_pdpa' => array( 'label' => __( 'Volunteer privacy notice', 'svlti' ), 'type' => 'textarea', 'help' => __( 'One sentence shown under the volunteer form. Leave empty to use the standard wording.', 'svlti' ) ),
				'embed_privacy_note' => array( 'label' => __( 'Privacy note for Google forms and maps', 'svlti' ), 'type' => 'textarea', 'help' => __( 'One or two sentences shown under every embedded Google Form and the Google map, for example that Google receives what visitors type and how the school uses it. Leave empty to hide the note. A link to your privacy policy page (Settings > Privacy) is added when one is set.', 'svlti' ) ),
				'turnstile_site'   => array( 'label' => __( 'Spam check: Cloudflare Turnstile site key', 'svlti' ), 'type' => 'text', 'help' => __( 'Optional. Adds a spam check to the website\'s own forms. Create a free Turnstile widget at dash.cloudflare.com and paste both keys. Leave empty to turn it off.', 'svlti' ) ),
				'turnstile_secret' => array( 'label' => __( 'Spam check: Cloudflare Turnstile secret key', 'svlti' ), 'type' => 'text' ),
				'form_course'    => array( 'label' => __( 'Default course registration form link', 'svlti' ), 'type' => 'url', 'help' => __( 'Used for any course that does not have its own registration link.', 'svlti' ) ),
			),
		),
		'news'       => array(
			'title'  => __( 'News', 'svlti' ),
			'help'   => __( 'The newsletter box on the News page. Hidden when the link is empty.', 'svlti' ),
			'fields' => array(
				'newsletter_url' => array( 'label' => __( 'Newsletter sign-up link', 'svlti' ), 'type' => 'url' ),
			),
		),
		'languages'  => array(
			'title'  => __( 'Languages', 'svlti' ),
			'help'   => __( 'The language switcher in the site header. English is always the first choice. Leave empty to hide the switcher.', 'svlti' ),
			'fields' => array(
				'languages' => array( 'label' => __( 'Extra languages', 'svlti' ), 'type' => 'textarea', 'help' => __( 'One per line: the language code, a space, then the name shown to visitors. Example: "km Khmer" or "zh-CN Chinese". Pages are machine-translated by Google Translate.', 'svlti' ) ),
			),
		),
		'milestones' => array(
			'title'  => __( 'Milestones', 'svlti' ),
			'help'   => __( 'The "What is Next" block at the end of the Milestones page. Leave the heading and text empty to hide it.', 'svlti' ),
			'fields' => array(
				'next_heading' => array( 'label' => __( '"What is Next" heading', 'svlti' ), 'type' => 'text' ),
				'next_text'    => array( 'label' => __( '"What is Next" text', 'svlti' ), 'type' => 'textarea' ),
				'next_button'  => array( 'label' => __( '"What is Next" button label', 'svlti' ), 'type' => 'text', 'help' => __( 'The button goes to the Events page and only shows once that page is published. Empty = "See Upcoming Events".', 'svlti' ) ),
			),
		),
		'social'     => array(
			'title'  => __( 'Social media (optional)', 'svlti' ),
			'help'   => __( 'Links appear in the footer only for the accounts you fill in.', 'svlti' ),
			'fields' => array(
				'social_facebook'  => array( 'label' => __( 'Facebook page', 'svlti' ), 'type' => 'url' ),
				'social_instagram' => array( 'label' => __( 'Instagram profile', 'svlti' ), 'type' => 'url' ),
				'social_linkedin'  => array( 'label' => __( 'LinkedIn page', 'svlti' ), 'type' => 'url' ),
				'social_youtube'   => array( 'label' => __( 'YouTube channel', 'svlti' ), 'type' => 'url' ),
			),
		),
	);
}

function svlti_settings_flat_fields() {
	$flat = array();
	foreach ( svlti_settings_fields() as $group ) {
		$flat += $group['fields'];
	}
	return $flat;
}

/** Values that were hard-coded in the theme before this page existed. Used only until the page is first saved. */
function svlti_settings_defaults() {
	return array(
		'contact_email'   => 'siloamcambodia@gmail.com',
		'languages'       => 'km Khmer',
		'contact_address' => "Tuol Damnak Village, Chong Doung Commune, Baray District, Kampong Thom Province,\nCambodia\n(Opposite Tuol Damnak Secondary School)",
		'contact_map_url' => 'https://maps.app.goo.gl/Z4azJwuciH6NTg867',
		'gift_levels'     => 'US$1,000 | One brick in our Brick by Brick campaign',
		'form_volunteer'  => 'https://docs.google.com/forms/d/e/1FAIpQLSdw5tsPk1pMdjhVmQ8g4e80ONYS0IsB9Ox5V5aluwZTzxypeg/viewform',
		'next_heading'    => 'SVLTI is slated to open in 2027',
		'next_text'       => 'We are building the school in phases. First, we need to build enough for the school to open and start teaching. Then we will grow it to its full planned size.',
	);
}

function svlti_settings_all() {
	$saved = get_option( SVLTI_SETTINGS_OPTION, null );
	if ( ! is_array( $saved ) ) {
		return svlti_settings_defaults(); // Never saved yet.
	}
	return $saved;
}

function svlti_setting( $key ) {
	$all = svlti_settings_all();
	return isset( $all[ $key ] ) && is_string( $all[ $key ] ) ? trim( $all[ $key ] ) : '';
}

function svlti_has_setting( $key ) {
	return svlti_setting( $key ) !== '';
}

/* ---------- Sanitising ---------- */

function svlti_sanitize_settings( $input ) {
	$input = is_array( $input ) ? wp_unslash( $input ) : array();
	$clean = array();
	foreach ( svlti_settings_flat_fields() as $key => $field ) {
		$raw = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? trim( $input[ $key ] ) : '';
		switch ( $field['type'] ) {
			case 'email':
				$value = sanitize_email( $raw );
				break;
			case 'url':
				$value = 'contact_map_url' === $key ? svlti_clean_map_input( $raw ) : esc_url_raw( $raw );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'shortcode_or_url':
				// The only field where a shortcode may be stored.
				if ( '' !== $raw && '[' === $raw[0] && ']' === substr( $raw, -1 ) ) {
					$value = wp_kses_post( $raw );
				} else {
					$value = esc_url_raw( $raw );
				}
				break;
			default:
				$value = sanitize_text_field( $raw );
		}
		$clean[ $key ] = $value;
	}
	return $clean;
}

/** Accepts a link or a pasted iframe embed code (pulls the src out of it). */
function svlti_clean_map_input( $raw ) {
	if ( preg_match( '/src=[\x22\x27]([^\x22\x27]+)/i', $raw, $m ) ) {
		$raw = html_entity_decode( $m[1] );
	}
	return esc_url_raw( $raw );
}

/* ---------- Admin page ---------- */

function svlti_settings_register() {
	register_setting(
		'svlti_settings_group',
		SVLTI_SETTINGS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'svlti_sanitize_settings',
			'default'           => array(),
		)
	);

	foreach ( svlti_settings_fields() as $gid => $group ) {
		add_settings_section(
			'svlti_section_' . $gid,
			$group['title'],
			static function () use ( $group ) {
				echo '<p>' . esc_html( $group['help'] ) . '</p>';
			},
			'svlti-settings'
		);
		foreach ( $group['fields'] as $key => $field ) {
			add_settings_field(
				'svlti_' . $key,
				$field['label'],
				'svlti_settings_render_field',
				'svlti-settings',
				'svlti_section_' . $gid,
				array_merge( $field, array( 'key' => $key, 'label_for' => 'svlti_' . $key ) )
			);
		}
	}
}
add_action( 'admin_init', 'svlti_settings_register' );

function svlti_settings_menu() {
	add_menu_page(
		__( 'SVLTI Settings', 'svlti' ),
		__( 'SVLTI Settings', 'svlti' ),
		'manage_options',
		'svlti-settings',
		'svlti_settings_page',
		'dashicons-admin-generic',
		30
	);
}
add_action( 'admin_menu', 'svlti_settings_menu' );

function svlti_settings_render_field( $args ) {
	$key   = $args['key'];
	$id    = 'svlti_' . $key;
	$name  = SVLTI_SETTINGS_OPTION . '[' . $key . ']';
	$value = svlti_setting( $key );
	switch ( $args['type'] ) {
		case 'textarea':
			printf( '<textarea id="%s" name="%s" rows="4" class="large-text">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( $value ) );
			break;
		case 'email':
			printf( '<input type="email" id="%s" name="%s" value="%s" class="regular-text" />', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
			break;
		case 'url':
			printf( '<input type="text" inputmode="url" id="%s" name="%s" value="%s" class="large-text" placeholder="https://" />', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
			break;
		default:
			printf( '<input type="text" id="%s" name="%s" value="%s" class="large-text" />', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
	}
	if ( ! empty( $args['help'] ) ) {
		echo '<p class="description">' . esc_html( $args['help'] ) . '</p>';
	}
}

function svlti_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'SVLTI Settings', 'svlti' ) . '</h1>';
	echo '<p>' . esc_html__( 'Details the website shows in several places. Fill in what you have; anything left empty is simply hidden on the site.', 'svlti' ) . '</p>';
	settings_errors();
	echo '<form method="post" action="options.php">';
	settings_fields( 'svlti_settings_group' );
	do_settings_sections( 'svlti-settings' );
	submit_button( __( 'Save settings', 'svlti' ) );
	echo '</form></div>';
}

/* ---------- Template helpers ---------- */

/** [svlti_setting key="contact_email" before="Email: " tag="strong"] (before/tag optional; prints nothing if empty). Always escaped; stored shortcodes are never executed here. */
function svlti_setting_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'key' => '', 'before' => '', 'tag' => '' ), $atts, 'svlti_setting' );
	$key  = sanitize_key( $atts['key'] );
	if ( ! isset( svlti_settings_flat_fields()[ $key ] ) || ! svlti_has_setting( $key ) ) {
		return '';
	}
	$out = nl2br( esc_html( svlti_setting( $key ) ) );
	if ( in_array( $atts['tag'], array( 'strong', 'em' ), true ) ) {
		$out = '<' . $atts['tag'] . '>' . $out . '</' . $atts['tag'] . '>';
	}
	return esc_html( $atts['before'] ) . $out;
}
add_shortcode( 'svlti_setting', 'svlti_setting_shortcode' );

/**
 * Block binding source svlti/setting: bind a paragraph or heading "content", or a button "text"/"url", to a setting:
 * "metadata":{"bindings":{"content":{"source":"svlti/setting","args":{"key":"contact_email"}}}}
 * Chosen alongside the shortcode because patterns that need show/hide logic use the PHP helpers directly,
 * and a binding keeps single paragraphs/buttons editable in the Site Editor with no custom block to maintain.
 */
function svlti_register_binding_source() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'svlti/setting',
		array(
			'label'              => __( 'SVLTI Setting', 'svlti' ),
			'get_value_callback' => static function ( $args ) {
				return isset( $args['key'] ) ? svlti_setting( sanitize_key( $args['key'] ) ) : '';
			},
		)
	);
}
add_action( 'init', 'svlti_register_binding_source' );

/** Turns a normal or share Google Form link into the embeddable viewform?embedded=true URL. Empty string if it is not a long-form Google Form link. */
function svlti_google_form_embed_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) || empty( $parts['path'] ) || 'docs.google.com' !== strtolower( $parts['host'] ) || 0 !== strpos( $parts['path'], '/forms/' ) ) {
		return '';
	}
	$path = preg_replace( '#/(viewform|edit|formResponse)$#', '', rtrim( $parts['path'], '/' ) );
	return 'https://docs.google.com' . $path . '/viewform?embedded=true';
}

/**
 * Echo a form for a setting: shortcode is rendered; Google Form becomes an iframe; any other URL (including forms.gle
 * short links, which cannot be embedded) becomes a button link. Returns false and prints nothing when the setting is
 * empty, so callers can show a "coming soon" message.
 */
function svlti_render_form( $key, $link_label = '' ) {
	$value = svlti_setting( $key );
	if ( '' === $value ) {
		return false;
	}
	if ( '[' === $value[0] ) {
		echo '<div class="svlti-form">' . do_shortcode( $value ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return true;
	}
	$embed = svlti_google_form_embed_url( $value );
	if ( $embed ) {
		// Native iframe lazy-loading: loads when near the viewport and needs no JS (no blank box when JS is off).
		printf(
			'<div class="svlti-form"><iframe src="%1$s" title="%2$s" width="100%%" height="900" style="border:0;max-width:100%%" loading="lazy">%3$s</iframe><p><a class="underline" href="%4$s" target="_blank" rel="noopener noreferrer">%5$s</a></p>%6$s</div>',
			esc_url( $embed ),
			esc_attr__( 'Form', 'svlti' ),
			esc_html__( 'Loading form...', 'svlti' ),
			esc_url( $value ),
			esc_html__( 'Open in new tab', 'svlti' ),
			function_exists( 'svlti_embed_privacy_note' ) ? svlti_embed_privacy_note() : '' // Built from escaped parts.
		);
		return true;
	}
	printf(
		'<p><a class="wp-block-button__link wp-element-button" href="%s" target="_blank" rel="noopener noreferrer">%s</a></p>',
		esc_url( $value ),
		esc_html( '' !== $link_label ? $link_label : __( 'Open the form', 'svlti' ) )
	);
	return true;
}

/** Map: iframe when the saved link is a Google embed URL, otherwise a plain link. Prints nothing if empty. */
function svlti_render_map() {
	$url = svlti_setting( 'contact_map_url' );
	if ( '' === $url ) {
		return;
	}
	if ( false !== strpos( $url, 'google.com/maps/embed' ) ) {
		// Click-to-load: Google Maps is heavy, so it loads only when asked (assets/js/lazy-embed.js).
		// Without JS the <noscript> iframe shows instead of the button.
		wp_enqueue_script( 'svlti-lazy-embed' );
		printf(
			'<div class="svlti-map-facade" data-svlti-embed><button type="button" class="svlti-map-facade__button svlti-btn" data-svlti-embed-load data-src="%1$s" data-title="%2$s" data-height="360" hidden>%3$s</button><noscript><iframe src="%1$s" title="%2$s" height="360" style="border:0;width:100%%" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></noscript></div><p><a href="%1$s" target="_blank" rel="noopener noreferrer" class="underline hover:no-underline">%4$s</a></p>%5$s',
			esc_url( $url ),
			esc_attr__( 'Map to the school', 'svlti' ),
			esc_html__( 'Show the map', 'svlti' ),
			esc_html__( 'Open the map in a new tab', 'svlti' ),
			function_exists( 'svlti_embed_privacy_note' ) ? svlti_embed_privacy_note() : '' // Built from escaped parts.
		);
		return;
	}
	printf( '<p><a href="%s" target="_blank" rel="noopener noreferrer" class="underline hover:no-underline">%s</a></p>', esc_url( $url ), esc_html__( 'View on Google Maps', 'svlti' ) );
}

/** Footer: [svlti_contact] prints email, phone and address; [svlti_social] prints the social links. Empty means nothing. */
function svlti_contact_shortcode( $atts = array() ) {
	$atts = shortcode_atts( array( 'address' => 'yes' ), $atts, 'svlti_contact' );
	$rows = '';
	if ( svlti_has_setting( 'contact_email' ) ) {
		$e     = svlti_setting( 'contact_email' );
		$rows .= '<li><a href="mailto:' . esc_attr( antispambot( $e ) ) . '">' . esc_html( antispambot( $e ) ) . '</a></li>';
	}
	if ( svlti_has_setting( 'contact_phone' ) ) {
		$p     = svlti_setting( 'contact_phone' );
		$rows .= '<li><a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $p ) ) . '">' . esc_html( $p ) . '</a></li>';
	}
	if ( 'no' !== $atts['address'] && svlti_has_setting( 'contact_address' ) ) {
		$rows .= '<li>' . nl2br( esc_html( svlti_setting( 'contact_address' ) ) ) . '</li>';
	}
	return '' === $rows ? '' : '<ul class="svlti-footer-contact text-paragraph-sm list-none p-0 m-0 flex flex-col gap-1">' . $rows . '</ul>';
}
add_shortcode( 'svlti_contact', 'svlti_contact_shortcode' );

function svlti_social_shortcode() {
	$networks = array(
		'social_facebook'  => 'Facebook',
		'social_instagram' => 'Instagram',
		'social_linkedin'  => 'LinkedIn',
		'social_youtube'   => 'YouTube',
	);
	$out = '';
	foreach ( $networks as $key => $name ) {
		if ( svlti_has_setting( $key ) ) {
			$out .= '<li><a href="' . esc_url( svlti_setting( $key ) ) . '" target="_blank" rel="noopener noreferrer" class="underline hover:no-underline">' . esc_html( $name ) . '</a></li>';
		}
	}
	return '' === $out ? '' : '<ul class="svlti-footer-social text-paragraph-sm list-none p-0 m-0 flex flex-wrap gap-4">' . $out . '</ul>';
}
add_shortcode( 'svlti_social', 'svlti_social_shortcode' );
