<?php

/**
 * Title: Conduct Details Section
 * Slug: svlti/conduct-details
 * Description: Student conduct rules, from the page's own content.
 */

defined('ABSPATH') || exit;

// The rules are the page's own content: Pages > Student Conduct. Each Details block is one item.
?>


<!-- wp:group {"className":"relative w-full","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group relative flex w-full">

    <!-- wp:heading {"className":"text-4xl font-semibold mb-6 gap-3"} -->
    <h2 class="wp-block-heading flex flex-col text-[28px] md:text-[36px] 2xl:text-[66px] text-left font-semibold mb-6 gap-3">

        <span class="drop-shadow text-[#333333]">Building <span class="text-dark-green">Respectful</span> And</span>
        <span class="text-dark-green drop-shadow">Caring Relationships</span>
    </h2>
    <!-- /wp:heading -->

    <!-- wp:group {"className":"gap-5","layout":{"type":"flex","orientation":"vertical"}} -->
    <div class="wp-block-group flex flex-col gap-5 w-full">

        <?php svlti_accordion_search('svlti-conduct', 'Search the rules'); ?>
        <?php svlti_page_accordion('svlti-conduct', 'svlti/content-conduct'); ?>

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
