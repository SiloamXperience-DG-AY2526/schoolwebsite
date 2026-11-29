<?php
/**
 * Title: General Inquiries Page
 * Slug: svlti/contact
 * Categories: page
 *
 * Hero, "Send us a message" card and help panel. The form comes from SVLTI Settings > General Inquiries form
 * (form-builder shortcode, or a Google Form link). The response-time text in the panel is the page's own content.
 */

defined('ABSPATH') || exit;

$svlti_courses   = get_page_by_path( 'curriculum/courses' );
$svlti_volunteer = get_page_by_path( 'get-involved/volunteer' );
$svlti_donate    = get_page_by_path( 'get-involved/donate' );
$svlti_location  = get_page_by_path( 'contact/location' );
$svlti_links     = array(
	array( __( 'Explore our courses', 'svlti' ), $svlti_courses ? get_permalink( $svlti_courses ) : home_url( '/curriculum/courses/' ) ),
	array( __( 'Become a volunteer', 'svlti' ), $svlti_volunteer ? get_permalink( $svlti_volunteer ) : home_url( '/get-involved/volunteer/' ) ),
	array( __( 'Support our work', 'svlti' ), $svlti_donate ? get_permalink( $svlti_donate ) : home_url( '/get-involved/donate/' ) ),
);
$svlti_location_url = $svlti_location ? get_permalink( $svlti_location ) : home_url( '/contact/location/' );
?>

<!-- wp:group {"className":"bg-elm-60 py-12 md:py-16 px-6 md:px-16 text-center"} -->
<div class="wp-block-group bg-elm-60 py-12 md:py-16 px-6 md:px-16 text-center">
    <!-- wp:heading {"level":1,"className":"text-header-lg md:text-header-xl text-dark-green mb-3"} -->
    <h1 class="wp-block-heading text-header-lg md:text-header-xl text-dark-green mb-3"><?php echo esc_html__( 'General Inquiries', 'svlti' ); ?></h1>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"className":"text-paragraph-lg text-neutral-200"} -->
    <p class="text-paragraph-lg text-neutral-200"><?php echo esc_html__( "We'd love to hear from you", 'svlti' ); ?></p>
    <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="max-w-7xl mx-auto px-6 md:px-16 py-10 md:py-12 grid gap-8 lg:grid-cols-3 items-start">

    <section class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 md:p-8 min-w-0" aria-labelledby="svlti-form-title">
        <h2 id="svlti-form-title" class="text-header-normal text-dark-green mb-4"><?php echo esc_html__( 'Send us a message', 'svlti' ); ?></h2>
        <noscript><p class="p-4 mb-4 rounded-lg bg-elm-60 text-neutral-200"><?php echo esc_html__( 'Please enable JavaScript to use this form.', 'svlti' ); ?></p></noscript>
        <?php
        if ( ! svlti_render_form( 'form_general', __( 'Open the inquiry form', 'svlti' ) ) ) {
            if ( svlti_has_setting( 'contact_email' ) ) {
                $svlti_email = svlti_setting( 'contact_email' );
                printf(
                    '<p class="text-paragraph-lg">%s <a class="underline" href="mailto:%s">%s</a></p>',
                    esc_html__( 'Our online form is coming soon. In the meantime, please email us at', 'svlti' ),
                    esc_attr( antispambot( $svlti_email ) ),
                    esc_html( antispambot( $svlti_email ) )
                );
            } else {
                echo '<p class="text-paragraph-lg">' . esc_html__( 'Our inquiry form is coming soon.', 'svlti' ) . '</p>';
            }
        }
        ?>
    </section>

    <aside class="flex flex-col gap-6 min-w-0" aria-label="<?php echo esc_attr__( 'Help', 'svlti' ); ?>">
        <section class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-header-sm text-dark-green mb-3"><?php echo esc_html__( "We're here to help", 'svlti' ); ?></h2>
            <div class="svlti-contact-response text-neutral-200 mb-4">
                <?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', get_the_ID() ) ) ); ?>
            </div>
            <ul class="list-none p-0 m-0 flex flex-col gap-2">
                <?php foreach ( $svlti_links as $svlti_link ) : ?>
                    <li><a class="underline text-dark-green font-semibold" href="<?php echo esc_url( $svlti_link[1] ); ?>"><?php echo esc_html( $svlti_link[0] ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <?php if ( svlti_has_setting( 'contact_address' ) ) : ?>
        <section class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-header-sm text-dark-green mb-3"><?php echo esc_html__( 'Find our village', 'svlti' ); ?></h2>
            <p class="text-neutral-200 mb-3"><?php echo nl2br( esc_html( svlti_setting( 'contact_address' ) ) ); ?></p>
            <a class="underline text-dark-green font-semibold" href="<?php echo esc_url( $svlti_location_url ); ?>"><?php echo esc_html__( 'Our Location', 'svlti' ); ?></a>
        </section>
        <?php endif; ?>
    </aside>
</div>
<!-- /wp:html -->
