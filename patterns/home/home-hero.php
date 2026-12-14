<?php

/**
 * Title: Hero Section
 * Slug: svlti/home-hero
 */

defined('ABSPATH') || exit;
?>

<!-- wp:group {"className":"hero-section flex flex-col items-center justify-center text-center px-5 pt-20","layout":{"type":"constrained"}} -->
<div class="wp-block-group hero-section flex flex-col items-center justify-center text-center px-5 pt-24">
    <!-- wp:heading {"textAlign":"center","level":1,"className":"text-4xl md:text-5xl font-bold text-accent mb-4"} -->
    <h1 class="wp-block-heading has-text-align-center home-hero__title font-bold text-accent mb-6">
        Shaping Tomorrow’s<br>

        <span class="relative inline-block align-bottom mt-3">
            Leaders

            <!-- wp:image {"sizeSlug":"full","className":"absolute left-1/2 -translate-x-1/2 pointer-events-none select-none max-w-full"} -->
            <figure class="wp-block-image size-full absolute left-1/2 -translate-x-1/2 pointer-events-none select-none max-w-full">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/home/underline.png" alt="" aria-hidden="true" />
            </figure>
            <!-- /wp:image -->

        </span>
    </h1>
    <!-- /wp:heading -->


    <!-- wp:paragraph {"align":"center","className":"text-brand max-w-2xl mx-auto text-lg mb-8"} -->
    <p class="has-text-align-center home-hero__lead max-w-2xl mx-auto mb-10">
        Learn more about the Siloam Vocational &amp; Life Skills Training Institute,
        where excellence in education shapes well-rounded global citizens.
    </p>
    <!-- /wp:paragraph -->

    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons">
        <!-- wp:button {"className":"hero-button"} -->
        <div class="wp-block-button hero-button">
            <a class="wp-block-button__link wp-element-button" href="#who-we-are"> Learn more </a>
        </div>
        <!-- /wp:button -->
        <?php $svlti_courses_url = function_exists('svlti_page_url') ? svlti_page_url('curriculum/courses') : ''; ?>
        <?php if ($svlti_courses_url !== '') : ?>
        <!-- wp:button {"className":"is-style-outline"} -->
        <div class="wp-block-button is-style-outline">
            <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($svlti_courses_url); ?>">Explore courses</a>
        </div>
        <!-- /wp:button -->
        <?php endif; ?>
    </div>
    <!-- /wp:buttons -->

    <!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"is-style-default"} -->
    <figure class="wp-block-image size-large is-style-default">
        <img
            src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/home/hero.webp"
            alt="SVLTI Students" />
    </figure>
    <!-- /wp:image -->
</div>
<!-- /wp:group -->