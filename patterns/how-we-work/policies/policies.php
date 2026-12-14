<?php

/**
 * Title: Policies Section
 * Slug: svlti/policies
 */

defined('ABSPATH') || exit;

// The policies are the page's own content: Pages > Policies. Each Details block is one item.
?>

<!-- wp:group {"className":"w-full","layout":{"flex","orientation":"horizontal"}} -->
<div class="wp-block-group flex flex-col w-full gap-6">

    <!-- wp:group {"className":"text-center","layout":{"type":"flex","orientation":"horizontal"}} -->
    <div class="wp-block-group flex flex-col gap-3 text-center">
        <!-- wp:heading {"className":"text-4xl font-bold text-gray-900"} -->
        <h2 class="wp-block-heading text-[36px] xl:text-[48px] 2xl:text-[60px] font-bold text-[#333333]">
            Policies That Put
        </h2>
        <!-- /wp:heading -->

        <!-- wp:heading {"className":"text-4xl font-bold text-dark-green"} -->
        <h2 class="wp-block-heading text-[36px] xl:text-[48px] 2xl:text-[60px] font-bold text-dark-green">
            Students First
        </h2>
        <!-- /wp:heading -->
    </div>
    <!-- /wp:group -->

    <!-- wp:html -->
    <div class="flex flex-col gap-6 w-full px-4">
        <?php svlti_accordion_search('svlti-policies', 'Search policies'); ?>
        <?php svlti_page_accordion('svlti-policies', 'svlti/content-policies'); ?>
    </div>
    <!-- /wp:html -->

</div>
<!-- /wp:group -->
