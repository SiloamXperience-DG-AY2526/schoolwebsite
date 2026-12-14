<?php

/**
 * Title: Our Story Section
 * Slug: svlti/our-story
 * Categories: featured
 * Description: Starter content for the Our Story page (Tools > SVLTI Site Setup). Wording from SVLTI, December 2026. Edit it in the page editor.
 */

defined('ABSPATH') || exit;
?>

<!-- wp:group {"className":"flex flex-col w-full gap-12"} -->
<div class="wp-block-group flex flex-col w-full gap-12">

    <!-- wp:group {"className":"bg-light-blue rounded-2xl p-12 reveal"} -->
    <div class="wp-block-group bg-light-blue rounded-2xl p-12 reveal">
        <!-- wp:paragraph {"className":"text-gray-800 max-w-3xl 2xl:text-xl"} -->
        <p class="text-gray-800 max-w-3xl 2xl:text-xl">SVLTI aims to enrol 200 students each year once it opens. Our work reaches more than 20 villages. These villages have 6,000 to 7,000 households and more than 20,000 people in Baray District and nearby areas.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"flex flex-wrap items-center gap-12"} -->
    <div class="wp-block-group flex flex-wrap items-center gap-12">

        <!-- wp:group {"className":"flex-1 min-w-[280px] reveal"} -->
        <div class="wp-block-group flex-1 min-w-[280px] reveal">
            <!-- wp:heading {"level":2,"className":"text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand mb-6"} -->
            <h2 class="wp-block-heading text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand mb-6">Where We Are Today</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"className":"text-gray-800 mb-4 2xl:text-xl"} -->
            <p class="text-gray-800 mb-4 2xl:text-xl">SVLTI is a vocational school being built in Kampong Thom, Cambodia, to train youth and women in hospitality, tourism, food, retail and wellness skills. It is slated to open in 2027. While we build, we already run English, leadership and computer literacy classes for youth in our temporary training facility.</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"className":"text-gray-800 2xl:text-xl"} -->
            <p class="text-gray-800 2xl:text-xl">Located in The Learners’ Village, SVLTI is run by Cambodian staff at the Siloam Mission &amp; Development Cambodia Organisation (SMDCO). SiloamXperience Outreach Limited (SOL) in Singapore supports our work.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"relative min-w-[280px] md:w-[45%] reveal"} -->
        <div class="wp-block-group relative min-w-[280px] md:w-[45%] reveal">
            <!-- wp:html -->
            <div class="wp-html absolute -left-5 top-8 w-[95%] h-[95%] bg-[#A6DCCB] z-10"></div>
            <!-- /wp:html -->

            <!-- wp:image {"sizeSlug":"large","className":"relative overflow-hidden shadow-md h-auto w-full z-20"} -->
            <figure class="wp-block-image size-large relative corner-images overflow-hidden shadow-md h-auto w-full z-20">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/home/history-1.webp" alt="Students learning computers" />
            </figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"flex flex-col gap-3 text-center"} -->
    <div id="milestones" class="wp-block-group flex flex-col gap-3 text-center">
        <!-- wp:heading {"level":2,"className":"text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand reveal"} -->
        <h2 class="wp-block-heading text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand reveal">Our Journey</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"text-gray-800 max-w-3xl mx-auto 2xl:text-xl"} -->
        <p class="text-gray-800 max-w-3xl mx-auto 2xl:text-xl">See how the school has taken shape since we started acquiring the land in 2012.</p>
        <!-- /wp:paragraph -->
        <!-- wp:paragraph {"className":"text-gray-800 max-w-3xl mx-auto 2xl:text-xl"} -->
        <p class="text-gray-800 max-w-3xl mx-auto 2xl:text-xl"><a href="/about/milestones/">See our full timeline of milestones</a></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
