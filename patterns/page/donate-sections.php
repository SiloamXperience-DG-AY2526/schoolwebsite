<?php
/**
 * Title: Donate page sections
 * Slug: svlti/donate-sections
 * Inserter: false
 */

defined('ABSPATH') || exit;
$email   = function_exists( 'svlti_setting' ) ? svlti_setting( 'contact_email' ) : '';
$url     = function_exists( 'svlti_setting' ) ? svlti_setting( 'donate_url' ) : '';
$label   = function_exists( 'svlti_setting' ) ? svlti_setting( 'donate_button_label' ) : '';
$receipt = function_exists( 'svlti_setting' ) ? svlti_setting( 'donate_receipt_url' ) : '';
$intro   = function_exists( 'svlti_setting' ) ? svlti_setting( 'donate_intro' ) : '';
if ( '' === $label ) {
	$label = __( 'Donate', 'svlti' );
}
$btn = 'svlti-btn svlti-btn--lg svlti-btn--inverse';
?>
<!-- wp:html -->
<div class="svlti-donate svlti-give">
	<div class="svlti-give__panel">
	<?php if ( '' !== $intro ) : ?>
		<p class="text-paragraph-lg mb-6"><?php echo nl2br( esc_html( $intro ) ); ?></p>
	<?php endif; ?>

	<?php if ( '' !== $url ) : ?>
		<p class="mb-10">
			<a class="<?php echo esc_attr( $btn ); ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( $label ); ?>
				<span class="screen-reader-text"><?php esc_html_e( '(opens in new tab)', 'svlti' ); ?></span>
			</a>
		</p>
	<?php else : ?>
		<p class="mb-10 text-paragraph-lg">
			<?php esc_html_e( 'Online donations are coming soon. Please contact us', 'svlti' ); ?><?php if ( '' !== $email ) : ?> <?php esc_html_e( 'at', 'svlti' ); ?> <a class="underline svlti-give__link" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>.
		</p>
	<?php endif; ?>

	</div>

	<?php if ( '' !== $receipt || '' !== $email ) : ?>
	<div class="svlti-give__card">
	<?php endif; ?>
	<?php if ( '' !== $receipt ) : ?>
		<h2 data-reveal class="text-header-md text-dark-green mb-3"><?php esc_html_e( 'Request a donation receipt', 'svlti' ); ?></h2>
		<p class="mb-4"><?php esc_html_e( 'Already donated? Use the form to ask for your receipt.', 'svlti' ); ?></p>
		<p>
			<a class="underline font-medium" href="<?php echo esc_url( $receipt ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Request a receipt', 'svlti' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( '(opens in new tab)', 'svlti' ); ?></span>
			</a>
		</p>
	<?php elseif ( '' !== $email ) : ?>
		<h2 data-reveal class="text-header-md text-dark-green mb-3"><?php esc_html_e( 'Request a donation receipt', 'svlti' ); ?></h2>
		<p><?php esc_html_e( 'To request a receipt, please email', 'svlti' ); ?> <a class="underline" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>.</p>
	<?php endif; ?>
	<?php if ( '' !== $receipt || '' !== $email ) : ?>
	</div>
	<?php endif; ?>
</div>
<!-- /wp:html -->
