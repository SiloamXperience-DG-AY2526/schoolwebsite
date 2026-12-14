<?php

/**
 * Title: Assessment Details Section
 * Slug: svlti/assessments-details
 * Description: How students are assessed. Wording from SVLTI, December 2026. Marks, pass mark, awarding body, re-assessment and appeals are added once SVLTI confirms them.
 */

defined('ABSPATH') || exit;

$svlti_assessment = [
    ['How we test', 'We use practical tests, written or spoken checks, and your teacher watching you work. Each test counts for a percentage of your result.'],
    ['Attendance', 'To receive a certificate, you must attend all classes. If you are unable to attend a certain number of classes, you may not be able to pass the class.'],
    ['Your certificate', 'If you pass, you receive a certificate. It shows your name, the course and the date.'],
];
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

            <?php svlti_accordion($svlti_assessment, 'svlti-assessment-types', 3); ?>

        </div>

    </div>

</div>
<!-- /wp:group -->
