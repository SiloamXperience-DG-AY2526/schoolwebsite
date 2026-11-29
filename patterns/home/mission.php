<?php

/**
 * Title: Mission Section
 * Slug: svlti/mission
 * Categories: featured
 */

defined('ABSPATH') || exit;
?>

<!-- wp:group {"className":"flex flex-wrap items-center justify-center gap-12 px-10 py-24 max-w-[90rem] mx-auto min-h-screen","layout":{"type":"constrained"}} -->
<div class="wp-block-group flex flex-wrap items-center justify-center gap-12 px-10 py-24 2xl:max-w-[110rem] max-w-7xl mx-auto min-h-screen">

    <!-- wp:group {"className":"flex-1 min-w-[280px] md:w-[45%] 2xl:w-[50%] reveal","layout":{"type":"constrained"}} -->
    <div class="wp-block-group flex-1 min-w-[280px] md:w-[45%] 2xl:w-[50%] reveal">

        <!-- wp:heading {"level":2,"className":"text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand mb-6"} -->
        <h2 class="wp-block-heading text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand mb-6">Our Mission</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"text-gray-800 mb-4 2xl:text-xl"} -->
        <p class="text-gray-800 mb-4 2xl:text-xl">
            We partner with communities in Cambodia to break the cycle of poverty. Through quality education,
            skills training, and hands-on support, we help people build better lives for themselves and their families.
        </p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"className":"text-gray-800 2xl:text-xl"} -->
        <p class="text-gray-800 2xl:text-xl">
            Every person deserves the chance to succeed, no matter how difficult their situation.
            We believe that when individuals grow stronger, entire communities transform.
        </p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"min-w-[280px] md:w-[50%] reveal"} -->
    <div class="wp-block-group min-w-[280px] md:w-[50%] reveal">

        <!-- wp:group {"className":"mission-container relative w-[30rem] h-[26rem] 2xl:w-[40rem] 2xl:h-[36rem]"} -->
        <div class="wp-block-group mission-container relative w-[30rem] h-[26rem] 2xl:w-[40rem] 2xl:h-[36rem]">

            <!-- wp:html -->
            <div class="absolute top-[5%] left-[50%] w-[100%] h-[80%] bg-light-green z-0"></div>
            <!-- /wp:html -->

            <!-- wp:image {"sizeSlug":"large","className":"absolute -top-10 -left-10 w-[30rem] 2xl:w-[40rem] shadow-lg z-10"} -->
            <figure class="wp-block-image size-large absolute -top-10 -left-10 w-[30rem] 2xl:w-[40rem] shadow-lg z-10">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/home/mission-1.webp" alt="Students smiling" />
            </figure>
            <!-- /wp:image -->

            <!-- wp:image {"sizeSlug":"large","className":"absolute -bottom-10 -right-10 w-[18rem] 2xl:w-[24rem] shadow-lg z-20"} -->
            <figure class="wp-block-image size-large absolute -bottom-10 -right-10 w-[18rem] 2xl:w-[24rem] shadow-lg z-20">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/home/mission-2.webp" alt="Children in classroom" />
            </figure>
            <!-- /wp:image -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->