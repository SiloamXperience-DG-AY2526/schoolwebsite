<?php

/**
 * Title: Our Story Section
 * Slug: svlti/our-story
 * Categories: featured
 * Description: Starter copy for the Our Story page. Replace with SVLTI-approved wording in the page editor.
 */

defined('ABSPATH') || exit;
?>

<!-- wp:group {"className":"flex flex-col w-full gap-12"} -->
<div class="wp-block-group flex flex-col w-full gap-12">

    <!-- wp:group {"className":"bg-light-blue rounded-2xl p-12 reveal"} -->
    <div class="wp-block-group bg-light-blue rounded-2xl p-12 reveal">
        <!-- wp:paragraph {"className":"text-gray-800 max-w-3xl 2xl:text-xl"} -->
        <p class="text-gray-800 max-w-3xl 2xl:text-xl">
            Siloam Vocational &amp; Life Skills Training Institute (SVLTI) helps young people in rural Cambodia
            gain the skills, confidence and support they need to build a better future. What started with a
            simple belief, that every person deserves a fair chance, has grown into a learning community where
            students train for real jobs and grow as people.
        </p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"flex flex-wrap items-center gap-12"} -->
    <div class="wp-block-group flex flex-wrap items-center gap-12">

        <!-- wp:group {"className":"flex-1 min-w-[280px] reveal"} -->
        <div class="wp-block-group flex-1 min-w-[280px] reveal">
            <!-- wp:heading {"level":2,"className":"text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand mb-6"} -->
            <h2 class="wp-block-heading text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand mb-6">How It Started</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"className":"text-gray-800 mb-4 2xl:text-xl"} -->
            <p class="text-gray-800 mb-4 2xl:text-xl">
                SVLTI grew out of something we saw again and again: young people in rural Cambodia leaving school
                without the skills or connections to find steady work. Without a way in, families stayed caught in
                the same cycle of poverty, one generation after the next.
            </p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"className":"text-gray-800 2xl:text-xl"} -->
            <p class="text-gray-800 2xl:text-xl">
                So we set out to build something different, a place where practical job training and life skills
                are taught side by side. Today that place is The Learners' Village. Here, students train in tourism
                and hospitality, build their English and computer skills, and learn to communicate, plan and lead
                with confidence.
            </p>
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

    <!-- wp:group {"className":"flex flex-col gap-6"} -->
    <div class="wp-block-group flex flex-col gap-6">
        <!-- wp:heading {"level":2,"className":"text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand reveal"} -->
        <h2 class="wp-block-heading text-3xl md:text-4xl 2xl:text-5xl font-bold text-brand reveal">What Makes Us Different</h2>
        <!-- /wp:heading -->

        <!-- wp:group {"className":"grid grid-cols-1 lg:grid-cols-3 gap-6 reveal-stagger","style":{"spacing":{"margin":{"top":"0"}}}} -->
        <div class="wp-block-group grid grid-cols-1 lg:grid-cols-3 gap-6 reveal-stagger" style="margin-top:0">
            <!-- wp:group {"className":"bg-white rounded-2xl p-6 shadow-md","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <div class="wp-block-group bg-white rounded-2xl p-6 shadow-md" style="margin-top:0">
                <!-- wp:heading {"level":3,"className":"text-xl font-semibold text-dark-green mb-2"} -->
                <h3 class="wp-block-heading text-xl font-semibold text-dark-green mb-2">Skills for real jobs</h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"text-gray-800 2xl:text-xl"} -->
                <p class="text-gray-800 2xl:text-xl">Our courses are built around the work available to students, from guiding tours and welcoming guests to using computers in an office. Students practise in real settings, so they finish ready to start.</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"bg-white rounded-2xl p-6 shadow-md","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <div class="wp-block-group bg-white rounded-2xl p-6 shadow-md" style="margin-top:0">
                <!-- wp:heading {"level":3,"className":"text-xl font-semibold text-dark-green mb-2"} -->
                <h3 class="wp-block-heading text-xl font-semibold text-dark-green mb-2">Growing the whole person</h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"text-gray-800 2xl:text-xl"} -->
                <p class="text-gray-800 2xl:text-xl">Alongside job training, students learn to communicate well, manage their time and look after one another. Teachers mentor each student, supporting their growth in class and beyond it.</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"className":"bg-white rounded-2xl p-6 shadow-md","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <div class="wp-block-group bg-white rounded-2xl p-6 shadow-md" style="margin-top:0">
                <!-- wp:heading {"level":3,"className":"text-xl font-semibold text-dark-green mb-2"} -->
                <h3 class="wp-block-heading text-xl font-semibold text-dark-green mb-2">Families and community</h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"className":"text-gray-800 2xl:text-xl"} -->
                <p class="text-gray-800 2xl:text-xl">When one person grows, their family and village grow with them. We work with local partners to offer evening literacy classes for parents, so whole families can learn together.</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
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
        <p class="text-gray-800 max-w-3xl mx-auto 2xl:text-xl">
            From our first classes to the courses we run today, these are some of the moments that have shaped SVLTI.
        </p>
        <!-- /wp:paragraph -->
        <!-- wp:paragraph {"className":"text-gray-800 max-w-3xl mx-auto 2xl:text-xl"} -->
        <p class="text-gray-800 max-w-3xl mx-auto 2xl:text-xl"><a href="/about/milestones/">See our full timeline of milestones</a></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
