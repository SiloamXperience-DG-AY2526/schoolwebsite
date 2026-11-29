<?php
/**
 * Course registration helpers: status, form source (course field, then SVLTI Settings default, then contact link)
 * and the Enrol pop-up. Used by patterns/courses/course.php and courses-grid.php.
 */

defined('ABSPATH') || exit;

/** Allowed registration statuses: value => text shown to visitors. */
function svlti_course_status_labels() {
	return array(
		'Open'        => __( 'Registration open', 'svlti' ),
		'Closed'      => __( 'Registration closed', 'svlti' ),
		'Full'        => __( 'Course full', 'svlti' ),
		'Coming soon' => __( 'Registration opens soon', 'svlti' ),
	);
}

/** One of Open, Closed, Full, Coming soon. An empty or unknown value means Open. */
function svlti_course_status( $post_id ) {
	$value = svlti_field( 'registration_status', $post_id );
	$all   = svlti_course_status_labels();
	return is_string( $value ) && isset( $all[ $value ] ) ? $value : 'Open';
}

/** Visible status text for a course. */
function svlti_course_status_label( $post_id ) {
	$all = svlti_course_status_labels();
	return $all[ svlti_course_status( $post_id ) ];
}

/** Badge colours by status (the text is always shown, so colour is never the only signal). */
function svlti_course_status_classes( $status ) {
	$map = array(
		'Open'        => 'svlti-status-open',
		'Closed'      => 'svlti-status-closed',
		'Full'        => 'svlti-status-full',
		'Coming soon' => 'svlti-status-soon',
	);
	return isset( $map[ $status ] ) ? $map[ $status ] : $map['Open'];
}

/** Small status badge HTML. */
function svlti_course_status_badge( $post_id ) {
	return sprintf(
		'<span class="svlti-status-badge inline-block rounded-full px-3 py-1 text-xs font-semibold %s">%s</span>',
		esc_attr( svlti_course_status_classes( svlti_course_status( $post_id ) ) ),
		esc_html( svlti_course_status_label( $post_id ) )
	);
}

/**
 * How Enrol behaves for a course.
 * Returns array( status, mode, url, embed, shortcode, contact ).
 * mode: dialog (embeddable form or shortcode), link (form that cannot be embedded), contact, or none.
 * Only Open courses get anything other than none.
 */
function svlti_course_enrol( $post_id ) {
	$out = array( 'status' => svlti_course_status( $post_id ), 'mode' => 'none', 'url' => '', 'embed' => '', 'shortcode' => '', 'contact' => '' );
	if ( 'Open' !== $out['status'] ) {
		return $out;
	}
	$source = trim( (string) svlti_field( 'registration_form_url', $post_id ) );
	if ( '' === $source && function_exists( 'svlti_setting' ) ) {
		$source = svlti_setting( 'form_course' );
	}
	if ( '' !== $source && '[' === $source[0] ) {
		$out['mode']      = 'dialog';
		$out['shortcode'] = $source;
		return $out;
	}
	if ( '' !== $source ) {
		$param = trim( (string) svlti_field( 'registration_prefill_param', $post_id ) );
		$args  = preg_match( '/^[A-Za-z0-9_.\-]+$/', $param ) ? array( $param => rawurlencode( get_the_title( $post_id ) ) ) : array();
		$out['url'] = $args ? add_query_arg( $args, $source ) : $source;
		$embed      = function_exists( 'svlti_google_form_embed_url' ) ? svlti_google_form_embed_url( $source ) : '';
		if ( $embed ) {
			$out['embed'] = $args ? add_query_arg( $args, $embed ) : $embed;
			$out['mode']  = 'dialog';
		} else {
			$out['mode'] = 'link';
		}
		return $out;
	}
	$page = get_page_by_path( 'contact/general-inquiries' );
	if ( $page ) {
		$out['contact'] = get_permalink( $page );
	} elseif ( function_exists( 'svlti_has_setting' ) && svlti_has_setting( 'contact_email' ) ) {
		$out['contact'] = 'mailto:' . antispambot( svlti_setting( 'contact_email' ) ) . '?subject=' . rawurlencode( sprintf( __( 'Enrol: %s', 'svlti' ), get_the_title( $post_id ) ) );
	}
	$out['mode'] = '' !== $out['contact'] ? 'contact' : 'none';
	return $out;
}

/**
 * Print the Enroll button (or the status text instead of it) and queue the dialog for the footer.
 * Button classes are passed in so the hero keeps its styling.
 */
function svlti_course_render_enrol( $post_id, $button_class ) {
	$e     = svlti_course_enrol( $post_id );
	$title = get_the_title( $post_id );
	if ( 'Open' !== $e['status'] ) {
		printf( '<p class="svlti-enrol-status text-white text-base font-semibold m-0" role="status">%s</p>', esc_html( svlti_course_status_label( $post_id ) ) );
		return;
	}
	if ( 'none' === $e['mode'] ) {
		printf( '<p class="svlti-enrol-status text-white text-base font-semibold m-0" role="status">%s</p>', esc_html__( 'Registration details coming soon', 'svlti' ) );
		return;
	}
	if ( 'contact' === $e['mode'] ) {
		printf( '<a class="%s" href="%s">%s</a>', esc_attr( $button_class ), esc_url( $e['contact'], array( 'http', 'https', 'mailto' ) ), esc_html__( 'Contact us to enrol', 'svlti' ) );
		return;
	}
	if ( 'link' === $e['mode'] ) {
		printf( '<a class="%s" href="%s" target="_blank" rel="noopener noreferrer">%s<span class="screen-reader-text"> %s</span></a>', esc_attr( $button_class ), esc_url( $e['url'] ), esc_html__( 'Enroll', 'svlti' ), esc_html__( '(opens in a new tab)', 'svlti' ) );
		return;
	}
	$dlg = 'svlti-enrol-' . (int) $post_id;
	// Without JavaScript the button is a plain link to the form; the script upgrades it to open the dialog.
	if ( '' !== $e['url'] ) {
		printf( '<a class="%s" href="%s" target="_blank" rel="noopener noreferrer" data-enrol-open="%s" aria-haspopup="dialog">%s</a>', esc_attr( $button_class ), esc_url( $e['url'] ), esc_attr( $dlg ), esc_html__( 'Enroll', 'svlti' ) );
	} else {
		printf( '<button type="button" class="%s" data-enrol-open="%s" aria-haspopup="dialog">%s</button>', esc_attr( $button_class ), esc_attr( $dlg ), esc_html__( 'Enroll', 'svlti' ) );
	}
	ob_start();
	?>
	<dialog id="<?php echo esc_attr( $dlg ); ?>" class="svlti-enrol-dialog" aria-labelledby="<?php echo esc_attr( $dlg ); ?>-title">
		<div class="svlti-enrol-dialog__inner">
			<h2 id="<?php echo esc_attr( $dlg ); ?>-title" class="svlti-enrol-dialog__title" tabindex="-1"><?php echo esc_html( sprintf( __( 'Enrol: %s', 'svlti' ), $title ) ); ?></h2>
			<div class="svlti-enrol-dialog__body">
				<?php if ( '' !== $e['embed'] ) : ?>
					<iframe title="<?php echo esc_attr( sprintf( __( 'Registration form for %s', 'svlti' ), $title ) ); ?>" data-src="<?php echo esc_url( $e['embed'] ); ?>" width="100%" height="700" style="border:0;max-width:100%"><?php esc_html_e( 'Loading form...', 'svlti' ); ?></iframe>
					<?php echo function_exists( 'svlti_embed_privacy_note' ) ? svlti_embed_privacy_note() : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
				<?php else : ?>
					<div class="svlti-form"><?php echo do_shortcode( $e['shortcode'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endif; ?>
			</div>
			<div class="svlti-enrol-dialog__actions">
				<?php if ( '' !== $e['url'] ) : ?>
					<a class="svlti-enrol-dialog__btn svlti-btn svlti-btn--secondary svlti-btn--sm" href="<?php echo esc_url( $e['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open in new tab', 'svlti' ); ?></a>
				<?php endif; ?>
				<button type="button" class="svlti-enrol-dialog__btn svlti-enrol-dialog__btn--close svlti-btn svlti-btn--sm" data-enrol-close><?php esc_html_e( 'Close', 'svlti' ); ?></button>
			</div>
		</div>
	</dialog>
	<?php
	$html = ob_get_clean();
	// Printed in the footer so the dialog is not nested inside the hero cover.
	add_action( 'wp_footer', static function () use ( $html ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput
	}, 5 );
}

/** Course page: load the dialog script (styles live in custom.css). */
function svlti_course_enrol_scripts() {
	if ( is_singular( 'course' ) ) {
		wp_enqueue_script(
			'svlti-course-enrol',
			get_template_directory_uri() . '/assets/js/course-enrol.js',
			array(),
			filemtime( get_template_directory() . '/assets/js/course-enrol.js' ),
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'svlti_course_enrol_scripts' );

