<?php
/**
 * Title: Join Us CTA Section
 * Slug: svlti/join-us-cta
 */

defined('ABSPATH') || exit;
?>

<!-- wp:group {"className":"mt-20 bg-white py-20","layout":{"type":"constrained"}} -->
<div class="wp-block-group mt-20 bg-white py-20">

    <!-- wp:group {"className":"max-w-7xl mx-auto px-6","layout":{"type":"constrained"}} -->
    <div class="wp-block-group max-w-7xl 2xl:max-w-screen mx-auto px-6">

        <!-- wp:group {"className":"grid lg:grid-cols-2 gap-12 items-center","layout":{"type":"constrained"}} -->
        <div class="wp-block-group grid lg:grid-cols-2 gap-12 items-center">

            <!-- wp:group {"className":"reveal","layout":{"type":"constrained"}} -->
            <div class="wp-block-group reveal">

                <!-- wp:heading {"level":2,"className":"text-eucalyptus-110 text-header-xxl mb-2 leading-tight"} -->
                <h2 class="wp-block-heading text-eucalyptus-110 text-header-xxl 2xl:text-[56px] mb-2 leading-tight">
                    Join Us In Making a<br>Difference
                </h2>
                <!-- /wp:heading -->

                <!-- wp:image {"align":"left","sizeSlug":"large","className":"w-[250px] mt-1"} -->
                <figure class="wp-block-image size-large alignleft w-[250px] 2xl:w-[320px] mt-1">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/abstract/underline.png" alt="" aria-hidden="true" />
                </figure>
                <!-- /wp:image -->


                <!-- wp:paragraph {"className":"text-gray-800 font-semibold mb-6 mt-8"} -->
                <p class="text-gray-800 font-semibold 2xl:text-2xl mb-6 mt-8 pt-6">Are you:</p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"space-y-4 mb-8","layout":{"type":"constrained"}} -->
                <div class="wp-block-group space-y-4 mb-8">

                    <!-- wp:group {"className":"flex items-start gap-3","layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group flex items-start gap-3">
                        <!-- wp:image {"sizeSlug":"thumbnail","className":"w-[24px]"} -->
                        <figure class="wp-block-image size-thumbnail w-[24px] 2xl:w-[34px]">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/abstract/tick.png" alt="" />
                        </figure>
                        <!-- /wp:image -->
                        <!-- wp:paragraph {"className":"text-paragraph-normal"} -->
                        <p class="text-paragraph-normal 2xl:text-xl">a good listener and communicator?</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"flex items-start gap-3","layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group flex items-start gap-3">
                        <!-- wp:image {"sizeSlug":"thumbnail","className":"w-[24px]"} -->
                        <figure class="wp-block-image size-thumbnail w-[24px] 2xl:w-[34px]">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/abstract/tick.png" alt="" />
                        </figure>
                        <!-- /wp:image -->
                        <!-- wp:paragraph {"className":"text-paragraph-normal"} -->
                        <p class="text-paragraph-normal 2xl:text-xl">open to new experiences and learning opportunities?</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"className":"flex items-start gap-3","layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group flex items-start gap-3">
                        <!-- wp:image {"sizeSlug":"thumbnail","className":"w-[24px]"} -->
                        <figure class="wp-block-image size-thumbnail w-[24px] 2xl:w-[34px]">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/abstract/tick.png" alt="" />
                        </figure>
                        <!-- /wp:image -->
                        <!-- wp:paragraph {"className":"text-paragraph-normal"} -->
                        <p class="text-paragraph-normal 2xl:text-xl">passionate about inspiring and motivating others to learn and explore?</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                </div>
                <!-- /wp:group -->

                <!-- wp:paragraph {"className":"text-eucalyptus-110 text-paragraph-normal mb-6"} -->
                <p class="text-eucalyptus-110 text-paragraph-normal mb-6 2xl:text-xl">Take the first step towards volunteering.</p>
                <!-- /wp:paragraph -->

                <!-- wp:buttons {"className":"join-button flex justify-center lg:justify-start"} -->
                <div class="wp-block-buttons join-button flex justify-center lg:justify-start">
                    <!-- wp:button -->
                    <div class="wp-block-button hero-button cursor-pointer">
                        <a href="/get-involved/volunteer"
                            class="wp-block-button__link">
                            Find out more
                        </a>
                    </div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->

            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"flex justify-center reveal","layout":{"type":"constrained"}} -->
            <div class="wp-block-group flex justify-center reveal">
                <!-- wp:image {"sizeSlug":"large","className":"svlti-join-photo w-[484px] h-[484px] rounded-full overflow-hidden border-4 border-white shadow-2xl"} -->
                <figure class="wp-block-image size-large svlti-join-photo w-[484px] h-[484px] 2xl:w-[580px] 2xl:h-[580px] rounded-full overflow-hidden border-4 border-white shadow-2xl">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/team/team.webp" alt="SVLTI Volunteers" />
                </figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->