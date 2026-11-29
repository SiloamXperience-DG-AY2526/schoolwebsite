<?php
/**
 * Language switcher (NFR-8). Uses the free Google Translate element, loaded only when needed.
 * Languages come from SVLTI Settings > Languages (one per line: "code Label", e.g. "km Khmer").
 * Empty = no switcher is shown.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** @return array<string,string> code => label */
function svlti_languages() {
	$out = array();
	foreach ( preg_split( '/\R/', svlti_setting( 'languages' ) ) as $line ) {
		if ( preg_match( '/^\s*([a-zA-Z]{2,3}(?:-[a-zA-Z]{2,4})?)\s+(.+?)\s*$/', $line, $m ) && 'en' !== strtolower( $m[1] ) ) {
			$out[ $m[1] ] = $m[2];
		}
	}
	return $out;
}

function svlti_render_language_switcher() {
	$langs = svlti_languages();
	if ( ! $langs ) {
		return '';
	}
	$html  = '<div class="svlti-lang" data-svlti-lang>';
	$html .= '<label class="svlti-lang__label" for="svlti-lang-select"><span class="screen-reader-text">' . esc_html__( 'Language', 'svlti' ) . '</span>';
	$html .= '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg></label>';
	$html .= '<select id="svlti-lang-select" class="svlti-lang__select" aria-label="' . esc_attr__( 'Language', 'svlti' ) . '">';
	$html .= '<option value="en">English</option>';
	foreach ( $langs as $code => $label ) {
		$html .= '<option value="' . esc_attr( $code ) . '">' . esc_html( $label ) . '</option>';
	}
	$html .= '</select></div>';
	return $html;
}

function svlti_language_scripts() {
	if ( ! svlti_languages() ) {
		return;
	}
	wp_enqueue_script(
		'svlti-language',
		get_template_directory_uri() . '/assets/js/language-switcher.js',
		array(),
		filemtime( get_template_directory() . '/assets/js/language-switcher.js' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
	wp_localize_script( 'svlti-language', 'svltiLang', array(
		'codes' => implode( ',', array_keys( svlti_languages() ) ),
	) );
}
add_action( 'wp_enqueue_scripts', 'svlti_language_scripts' );
