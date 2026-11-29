<?php

/**
 * Title: Find Us Page
 * Slug: svlti/findUs
 * Categories: page
 *
 * Address, phone, email and map all come from SVLTI Settings. Anything left empty is hidden.
 */

defined('ABSPATH') || exit;

$svlti_address = svlti_setting( 'contact_address' );
$svlti_map     = svlti_setting( 'contact_map_url' );
$svlti_dir     = '';
if ( '' !== $svlti_address ) {
    $svlti_dir = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( preg_replace( '/\s+/', ' ', $svlti_address ) );
} elseif ( '' !== $svlti_map && false === strpos( $svlti_map, 'google.com/maps/embed' ) ) {
    $svlti_dir = $svlti_map;
}
?>

<!-- wp:group {"className":"bg-elm-60 py-12 md:py-16 px-6 md:px-16 text-center"} -->
<div class="wp-block-group bg-elm-60 py-12 md:py-16 px-6 md:px-16 text-center">
    <!-- wp:heading {"level":1,"className":"text-header-lg md:text-header-xl text-dark-green mb-3"} -->
    <h1 class="wp-block-heading text-header-lg md:text-header-xl text-dark-green mb-3"><?php echo esc_html__( 'Our Location', 'svlti' ); ?></h1>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"className":"text-paragraph-lg text-neutral-200"} -->
    <p class="text-paragraph-lg text-neutral-200"><?php echo esc_html__( 'Come and visit us', 'svlti' ); ?></p>
    <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="max-w-7xl mx-auto px-6 md:px-16 py-10 md:py-12 flex flex-col gap-10">
    <?php if ( '' !== $svlti_address || svlti_has_setting( 'contact_phone' ) || svlti_has_setting( 'contact_email' ) || '' !== $svlti_map ) : ?>
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden grid lg:grid-cols-2">
        <div class="p-6 md:p-8 flex flex-col gap-4 min-w-0">
            <h2 class="text-header-normal text-dark-green"><?php echo esc_html__( 'Find our village', 'svlti' ); ?></h2>
            <?php if ( '' !== $svlti_address ) : ?>
                <p class="text-neutral-200"><?php echo nl2br( esc_html( $svlti_address ) ); ?></p>
            <?php endif; ?>
            <?php echo svlti_contact_shortcode( array( 'address' => 'no' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
            <?php if ( '' !== $svlti_dir ) : ?>
                <p><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $svlti_dir ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Get directions', 'svlti' ); ?></a></p>
            <?php endif; ?>
        </div>
        <?php if ( '' !== $svlti_map ) : ?>
        <div class="min-w-0"><?php svlti_render_map(); ?></div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<!-- /wp:html -->

<!-- wp:group {"className":"max-w-7xl mx-auto px-6 md:px-16 pb-12 flex flex-col gap-8","layout":{"type":"default"}} -->
<div class="wp-block-group max-w-7xl mx-auto px-6 md:px-16 pb-12 flex flex-col gap-8">

                <!-- wp:heading {"level":2,"className":"text-header-lg text-eucalyptus-110"} -->
                <h2 class="wp-block-heading text-header-lg text-eucalyptus-110">Near by landmarks</h2>
                <!-- /wp:heading -->

                <!-- wp:columns {"className":"grid md:grid-cols-2 w-full gap-10"} -->
                <div class="wp-block-columns grid md:grid-cols-2 w-full gap-10">

                    <!-- wp:column {"className":"bg-white rounded-2xl shadow-lg overflow-hidden w-full"} -->
                    <div class="wp-block-column bg-white rounded-2xl shadow-lg overflow-hidden w-full h-full">

                        <!-- wp:group {"className":"","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group ">
                            <!-- wp:group {"className":"rounded-xl overflow-hidden","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group rounded-xl overflow-hidden">
                                <!-- wp:image {"alt":"School","className":"w-full h-64 object-cover"} -->
                                <figure class="wp-block-image w-full h-64 object-cover find-img">
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/places/schoolv2.webp"
                                        alt="School" />
                                </figure>
                                <!-- /wp:image -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:group {"className":"p-6","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group p-6">
                            <!-- wp:heading {"level":2,"className":"text-2xl font-bold text-elm-120 mb-2"} -->
                            <h2 class="wp-block-heading text-2xl font-bold text-elm-120 mb-2">Tuol Damnak Secondary
                                School</h2>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"className":"text-gray-600 text-base"} -->
                            <p class="text-gray-600 text-base">Opposite the institute</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"className":"bg-white rounded-2xl shadow-lg overflow-hidden w-full"} -->
                    <div class="wp-block-column bg-white rounded-2xl shadow-lg overflow-hidden w-full h-full">

                        <!-- wp:group {"className":"","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group ">
                            <!-- wp:group {"className":"rounded-xl overflow-hidden","layout":{"type":"constrained"}} -->
                            <div class="wp-block-group rounded-xl overflow-hidden">
                                <!-- wp:image {"alt":"School","className":"w-full h-64 object-cover"} -->
                                <figure class="wp-block-image w-full h-64 object-cover find-img">
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/places/chong-doung-commune-hall.jpg"
                                        alt="Campus Building" />
                                </figure>
                                <!-- /wp:image -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:group {"className":"p-6","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group p-6">
                            <!-- wp:group {"className":"flex items-center gap-3","layout":{"type":"default"}} -->
                            <div class="wp-block-group flex items-center gap-3">
                                <!-- wp:image {"sizeSlug":"thumbnail","className":"w-[24px]"} -->
                                <figure class="wp-block-image size-thumbnail w-[24px]">
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/abstract/pin.png"
                                        alt="pin" />
                                </figure>
                                <!-- /wp:image -->

                                <!-- wp:heading {"level":2,"className":"text-2xl text-header-sm text-elm-120"} -->
                                <h2 class="wp-block-heading text-2xl text-header-sm text-elm-120">
                                    <a href="https://maps.app.goo.gl/vyR8Fdqc3PVLDcgg7?g_st=iw" target="_blank"
                                        rel="noopener noreferrer" class="underline hover:no-underline">
                                        Address
                                    </a>
                                </h2>
                                <!-- /wp:heading -->

                            </div>
                            <!-- /wp:group -->

                            <!-- wp:paragraph {"className":"text-gray-600 text-base"} -->
                            <p class="text-gray-600 text-base">Chong Doung Commune Hall</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                    </div>
                    <!-- /wp:column -->

                </div>
                <!-- /wp:columns -->


</div>
<!-- /wp:group -->
