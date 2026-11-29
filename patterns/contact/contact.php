<?php

/**
 * Title: Contact Us Page
 * Slug: svlti/contact
 * Categories: page
 */

if ( ! function_exists('render_wpform_by_title') ) {
    function render_wpform_by_title( string $title, bool $show_title = false, bool $show_desc = false ): void {
        if ( ! function_exists('wpforms_display') ) return;

        $form = get_page_by_title( $title, OBJECT, 'wpforms' );
        if ( ! $form || $form->post_status === 'trash' ) return;

        wpforms_display( (int) $form->ID, $show_title, $show_desc );
    }
}
?>

<!-- wp:group {"className":"bg-gradient-to-b from-white to-elm-60 min-h-screen font-sans","layout":{"type":"constrained"}} -->
<div class="wp-block-group bg-gradient-to-b from-white to-elm-60 min-h-screen font-sans">

    <!-- wp:group {"className":"max-w-screen mx-auto pl-8 pr-16 py-12","layout":{"type":"constrained"}} -->
    <div class="wp-block-group max-w-screen mx-auto pl-8 pr-16 py-12">

        <!-- wp:columns {"className":"flex gap-12"} -->
        <div class="wp-block-columns flex gap-12">

        <!-- wp:template-part {"slug":"side-menu-contact"} /-->


            <!-- wp:column {"className":"flex-1"} -->
            <div class="wp-block-column flex-1">


                <!-- wp:heading {"level":1,"className":"text-header-xxl text-eucalyptus-100 mb-6"} -->
                <h1 class="wp-block-heading text-header-xxl text-eucalyptus-100 mb-6">Contact Us</h1>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"text-neutral-120 text-paragraph-lg mb-8 max-w-3xl"} -->
                <p class="text-neutral-120 text-paragraph-lg mb-8 max-w-3xl">
                    We'd love to hear from you! Whether you're a parent, student, partner, or volunteer, please use the form below and our team will get back to you within 2–3 business days.
                </p>
                <!-- /wp:paragraph -->
                <?php
                // Form from SVLTI Settings (Google Form or shortcode); falls back to the WPForms "Contact Form", then a neutral message.
                if ( ! svlti_render_form( 'form_general', __( 'Open the inquiry form', 'svlti' ) ) ) {
                    ob_start();
                    render_wpform_by_title('Contact Form');
                    $svlti_wpform = ob_get_clean();
                    if ( '' !== trim( $svlti_wpform ) ) {
                        echo $svlti_wpform; // phpcs:ignore WordPress.Security.EscapeOutput
                    } else {
                        echo '<p class="text-paragraph-lg">' . esc_html__( 'Our inquiry form is coming soon.', 'svlti' ) . '</p>';
                    }
                }
                ?>                

            </div>
            <!-- /wp:column -->

        </div>
        <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->