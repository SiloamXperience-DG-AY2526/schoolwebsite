<?php
/**
 * Title: Volunteer page sections
 * Slug: svlti/volunteer-sections
 * Inserter: false
 */

defined('ABSPATH') || exit;
$form  = function_exists( 'svlti_setting' ) ? svlti_setting( 'form_volunteer' ) : '';
$pdpa  = function_exists( 'svlti_setting' ) ? svlti_setting( 'volunteer_pdpa' ) : '';
if ( '' === $pdpa ) {
	$pdpa = __( 'Your details are used only to process your volunteer application and will not be shared without your consent.', 'svlti' );
}
?>
<!-- wp:heading {"level":2,"className":"text-header-md text-dark-green mb-4 reveal"} -->
<h2 class="wp-block-heading text-header-md text-dark-green mb-4 reveal">Volunteer projects</h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"svlti/project-grid"} /-->

<!-- wp:html -->
<section class="svlti-volunteer-form mt-12" aria-labelledby="svlti-volunteer-signup">
	<h2 data-reveal id="svlti-volunteer-signup" class="text-header-md text-dark-green mb-4"><?php esc_html_e( 'Sign up to volunteer', 'svlti' ); ?></h2>
	<?php if ( '' !== $form ) : ?>
		<?php
		if ( function_exists( 'svlti_render_form' ) ) {
			ob_start();
			svlti_render_form( 'form_volunteer', __( 'Open the volunteer form', 'svlti' ) );
			$out = ob_get_clean();
			echo $out; // phpcs:ignore WordPress.Security.EscapeOutput -- svlti_render_form() escapes its own output (shortcode output is the form plugin's).
			if ( false !== strpos( $out, '<iframe' ) ) :
				?>
				<p class="mt-3"><a class="underline" href="<?php echo esc_url( $form ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open in new tab', 'svlti' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in new tab)', 'svlti' ); ?></span></a></p>
				<?php
			endif;
		}
		?>
		<p class="mt-4 text-sm text-neutral-120"><?php echo esc_html( $pdpa ); ?></p>
	<?php else : ?>
		<?php svlti_builtin_form( 'volunteer' ); ?>
	<?php endif; ?>
</section>
<!-- /wp:html -->
