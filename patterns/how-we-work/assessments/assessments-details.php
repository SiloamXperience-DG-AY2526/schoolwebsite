<?php

/**
 * Title: Assessment Details Section
 * Slug: svlti/assessments-details
 * Description: How students are assessed, from the page's own content.
 */

defined('ABSPATH') || exit;

// The text is the page's own content: Pages > Assessments. Each Details block is one item.
?>

<!-- wp:group {"className":"relative w-full","layout":{"type":"flex"}} -->
<div class="wp-block-group relative w-full flex">

    <!-- wp:group {"className":"w-full flex flex-col gap-10 px-6 md:px-12 2xl:px-24"} -->
    <div class="wp-block-group w-full flex flex-col gap-10">

        <h2 class="wp-block-heading flex flex-col text-left font-semibold gap-3
                   text-[28px] md:text-[36px] 2xl:text-[66px]">
            <span class="drop-shadow text-[#333333]">How You Are</span>
            <span class="text-dark-green drop-shadow"> Assessed</span>
        </h2>

        <div class="wp-block-group flex flex-col gap-5">

            <?php svlti_page_accordion('svlti-assessment-types', 'svlti/content-assessments'); ?>

        </div>

    </div>

</div>
<!-- /wp:group -->
