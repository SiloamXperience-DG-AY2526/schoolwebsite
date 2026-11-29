<?php
/**
 * Title: Volunteer Project Listing
 * Slug: svlti/listings
 */

defined('ABSPATH') || exit;
?>

<!-- wp:group {"className":"min-h-screen","layout":{"type":"constrained"}} -->
<div class="wp-block-group min-h-screen">

    <!-- wp:group {"className":"max-w-7xl mx-auto px-6 py-12","layout":{"type":"constrained"}} -->
    <div class="wp-block-group max-w-7xl mx-auto px-6 py-12">

        <!-- wp:group {"className":"grid grid-cols-1 md:grid-cols-3 gap-8 mb-12","layout":{"type":"constrained"}} -->
        <div class="wp-block-group grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">

            <!-- wp:group {"className":"bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full listing-card","layout":{"type":"constrained"}} -->
            <div class="wp-block-group bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full listing-card">

                <!-- wp:image {"sizeSlug":"large","className":"w-full h-64 overflow-hidden"} -->
                <figure class="wp-block-image size-large w-full h-64 overflow-hidden">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/listing/students.webp" alt="Students" />
                </figure>
                <!-- /wp:image -->

                <!-- wp:group {"className":"p-6 flex flex-col flex-1","layout":{"type":"constrained"}} -->
                <div class="wp-block-group p-6 flex flex-col flex-1">
                    <!-- wp:heading {"level":3,"className":"text-header-sm mb-4"} -->
                    <h3 class="text-header-sm mb-4">Back to School Drive</h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"text-neutral-120 text-paragraph-normal mb-4 flex-1 leading-relaxed"} -->
                    <p class="text-neutral-120 text-paragraph-normal mb-4 flex-1 leading-relaxed">
                        Help every child start school ready to learn. Donate now to provide bags, stationery, and uniforms.
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"className":"inline-block px-4 py-1 rounded-full bg-eucalyptus-70 text-neutral-100 text-paragraph-xsm mb-6"} -->
                    <p class="inline-block px-4 py-1 rounded-full bg-eucalyptus-70 text-neutral-100 text-paragraph-xsm mb-6">
                        Fundraising
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"mt-auto w-full flex justify-end"} -->
                    <div class="wp-block-buttons mt-auto w-full flex justify-end">
                        <!-- wp:button -->
                        <div class="wp-block-button listing-button text-button-normal">
                            <a href="/get-involved/volunteer"
                                class="wp-block-button__link">
                                I'm interested
                            </a>
                        </div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full listing-card","layout":{"type":"constrained"}} -->
            <div class="wp-block-group bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full listing-card">

                <!-- wp:image {"sizeSlug":"large","className":"w-full h-64 overflow-hidden"} -->
                <figure class="wp-block-image size-large w-full h-64 overflow-hidden">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/listing/kids.webp" alt="Kids" />
                </figure>
                <!-- /wp:image -->

                <!-- wp:group {"className":"p-6 flex flex-col flex-1","layout":{"type":"constrained"}} -->
                <div class="wp-block-group p-6 flex flex-col flex-1">
                    <!-- wp:heading {"level":3,"className":"text-header-sm mb-4"} -->
                    <h3 class="text-header-sm mb-4">Mentoring Program</h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"text-neutral-120 text-paragraph-normal mb-4 flex-1 leading-relaxed"} -->
                    <p class="text-neutral-120 text-paragraph-normal mb-4 flex-1 leading-relaxed">
                        Guide and inspire students through personalized mentorship and support for academic and personal growth.
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"className":"inline-block px-4 py-1 rounded-full bg-eucalyptus-70 text-neutral-100 text-paragraph-xsm mb-6"} -->
                    <p class="inline-block px-4 py-1 rounded-full bg-eucalyptus-70 text-neutral-100 text-paragraph-xsm mb-6">
                        Mentoring
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"mt-auto w-full flex justify-end"} -->
                    <div class="wp-block-buttons mt-auto w-full flex justify-end">
                        <!-- wp:button -->
                        <div class="wp-block-button listing-button text-button-normal">
                            <a href="/get-involved/volunteer"
                                class="wp-block-button__link">
                                I'm interested
                            </a>
                        </div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full listing-card","layout":{"type":"constrained"}} -->
            <div class="wp-block-group bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col h-full listing-card">

                <!-- wp:image {"sizeSlug":"large","className":"w-full h-64 overflow-hidden"} -->
                <figure class="wp-block-image size-large w-full h-64 overflow-hidden">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/listing/kids-2.webp" alt="Kids-2" />
                </figure>
                <!-- /wp:image -->

                <!-- wp:group {"className":"p-6 flex flex-col flex-1","layout":{"type":"constrained"}} -->
                <div class="wp-block-group p-6 flex flex-col flex-1">
                    <!-- wp:heading {"level":3,"className":"text-header-sm mb-4"} -->
                    <h3 class="text-header-sm mb-4">Admin Support</h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"className":"text-neutral-120 text-paragraph-normal mb-4 flex-1 leading-relaxed"} -->
                    <p class="text-neutral-120 text-paragraph-normal mb-4 flex-1 leading-relaxed">
                        Help us organize events, manage communications, and support our operations to run smoothly.
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"className":"inline-block px-4 py-1 rounded-full bg-eucalyptus-70 text-neutral-100 text-paragraph-xsm mb-6"} -->
                    <p class="inline-block px-4 py-1 rounded-full bg-eucalyptus-70 text-neutral-100 text-paragraph-xsm mb-6">
                        Admin
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:buttons {"className":"mt-auto w-full flex justify-end"} -->
                    <div class="wp-block-buttons mt-auto w-full flex justify-end">
                        <!-- wp:button -->
                        <div class="wp-block-button listing-button text-button-normal">
                            <a href="/get-involved/volunteer"
                                class="wp-block-button__link">
                                I'm interested
                            </a>
                        </div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->

                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->