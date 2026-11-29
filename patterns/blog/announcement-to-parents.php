<?php

/**
 * Title: Announcement  Page
 * Slug: svlti/announcementsToParents
 * Categories: page
 */

defined('ABSPATH') || exit;
?>


<!-- wp:group {"className":"relative w-full","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group relative flex flex-col w-full">

    <!-- wp:heading {"level":1,"className":"text-header-xxxl font-bold text-eucalyptus-110 mb-8 drop-shadow-[0_4px_4px_rgba(0,0,0,0.25)]"} -->
    <h1 class="wp-block-heading text-header-xxxl font-bold text-eucalyptus-110 mb-8 drop-shadow-[0_4px_4px_rgba(0,0,0,0.25)]">
        Announcements to Parents
    </h1>
    <!-- /wp:heading -->

    <!-- wp:html -->
    <?php
    $announcements = [
        [
            'title' => 'Parent–Teacher Conferences (Years 1–6) — 17 July',
            'content' => 'Payments can be made via bank transfer, cheque, or through the school\'s online payment portal.'
        ],
        [
            'title' => 'School Closed for Pchum Ben - 24 May',
            'content' => 'The school will be closed on 24 September for Pchum Ben. Normal lessons will resume on the next scheduled school day. Please contact the office if you need assistance with childcare arrangements.'
        ],
        [
            'title' => 'Annual Sports Day Reminder — 7 April',
            'content' => 'Payments can be made via bank transfer, cheque, or through the school\'s online payment portal.'
        ],
        [
            'title' => 'Payment Reminder: Term 2 Fees - 1 Jan',
            'content' => 'Payments can be made via bank transfer, cheque, or through the school\'s online payment portal.'
        ]
    ];
    ?>


    <?php
    // Shared accordion (functions.php + assets/js/accordion.js).
    svlti_accordion(array_map(fn($a) => [$a['title'], $a['content']], $announcements), 'svlti-announcements', 2);
    ?>
    <!-- /wp:html -->

</div>
<!-- /wp:group -->