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
$campaigns = array_filter( array(
	'Give to Brick by Brick' => svlti_setting( 'campaign_brick_url' ),
	'Sponsor a room'         => svlti_setting( 'campaign_room_url' ),
	'Support the students'   => svlti_setting( 'campaign_student_url' ),
) );
$gifts = svlti_lines( svlti_setting( 'gift_levels' ) );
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

<?php if ( $campaigns ) : ?>
<section class="svlti-campaigns" aria-labelledby="svlti-campaigns-title">
	<h2 id="svlti-campaigns-title" class="text-header-md text-dark-green"><?php esc_html_e( 'Choose a campaign', 'svlti' ); ?></h2>
	<div class="svlti-campaigns__row">
		<?php foreach ( $campaigns as $name => $link ) : ?>
		<a class="svlti-btn" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $name ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in new tab)', 'svlti' ); ?></span></a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $gifts ) : ?>
<section id="svlti-gifts" class="svlti-gifts" aria-labelledby="svlti-gifts-title">
	<h2 id="svlti-gifts-title" class="text-header-md text-dark-green"><?php esc_html_e( 'What your gift pays for', 'svlti' ); ?></h2>
	<dl>
		<?php foreach ( $gifts as $gift ) : ?>
		<div><dt><?php echo esc_html( $gift[0] ); ?></dt><dd><?php echo esc_html( $gift[1] ); ?></dd></div>
		<?php endforeach; ?>
	</dl>
</section>
<?php endif; ?>
<!-- /wp:html -->
