<?php

/**
 * Title: Conduct Details Section
 * Slug: svlti/conduct-details
 * Description: Student conduct rules. Wording from SVLTI, December 2026.
 */

defined('ABSPATH') || exit;

// Built from SVLTI Settings, so a missing phone number or email is simply left out.
$svlti_phone = function_exists('svlti_setting') ? svlti_setting('contact_phone') : '';
$svlti_email = function_exists('svlti_setting') ? svlti_setting('contact_email') : '';
$svlti_ways  = array();
if ($svlti_phone !== '') {
    $svlti_ways[] = 'call <a href="tel:' . esc_attr(preg_replace('/[^\d+]/', '', $svlti_phone)) . '">' . esc_html($svlti_phone) . '</a>';
}
if ($svlti_email !== '') {
    $svlti_ways[] = 'send a message to <a href="mailto:' . esc_attr(antispambot($svlti_email)) . '">' . esc_html(antispambot($svlti_email)) . '</a>';
}
$svlti_concern = 'If you have a worry or a complaint, please tell us.' . ($svlti_ways ? ' You can ' . implode(' or ', $svlti_ways) . '.' : '');

$svlti_conduct = [
    ['Respect and dignity', 'Students treat each other, teachers and guests with respect.'],
    ['Attendance and punctuality', 'Please come to class on time. If you cannot come, you will have to inform us by phone in advance.'],
    ['Safety and child safeguarding', 'We keep all students safe.'],
    ['Uniform, hygiene and appearance', 'Students are expected to be dressed in uniform at all times. Please keep yourself clean and neat.'],
    ['Phones, computers and equipment', 'Please use computers and equipment with care to prevent any damage. Phones are not allowed to be used in class, unless used for class and permitted by the teacher.'],
    ['Honesty in study and assessments', 'We expect students to learn. Do your own work. Do not copy or cheat in tests. See <a href="' . esc_url(home_url('/curriculum/assessments/')) . '">Assessments</a>.'],
    ['Raising a concern or complaint', $svlti_concern],
    ['When rules are broken', 'If a rule is broken, we first talk with the student. Next, we may give a written warning. If problems continue, the student may have to leave the course.'],
    ['Parents and guardians', 'We ask parents and guardians to support their child in their studies, and to be contactable by the school.'],
];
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

        <?php svlti_accordion($svlti_conduct, 'svlti-conduct'); ?>

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
