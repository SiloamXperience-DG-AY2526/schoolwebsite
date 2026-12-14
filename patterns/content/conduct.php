<?php

/**
 * Title: Student Conduct copy
 * Slug: svlti/content-conduct
 * Inserter: false
 * Description: Starter content for the Student Conduct page (Tools > SVLTI Site Setup). Each "Details" block is one accordion item.
 */

defined('ABSPATH') || exit;

echo svlti_details_markup(array( // phpcs:ignore WordPress.Security.EscapeOutput -- escapes its parts.
    array('Respect and dignity', 'Students treat each other, teachers and guests with respect.'),
    array('Attendance and punctuality', 'Please come to class on time. If you cannot come, you will have to inform us by phone in advance.'),
    array('Safety and child safeguarding', 'We keep all students safe.'),
    array('Uniform, hygiene and appearance', 'Students are expected to be dressed in uniform at all times. Please keep yourself clean and neat.'),
    array('Phones, computers and equipment', 'Please use computers and equipment with care to prevent any damage. Phones are not allowed to be used in class, unless used for class and permitted by the teacher.'),
    array('Honesty in study and assessments', 'We expect students to learn. Do your own work. Do not copy or cheat in tests. See <a href="/curriculum/assessments/">Assessments</a>.'),
    array('Raising a concern or complaint', 'If you have a worry or a complaint, please tell us. You can <a href="/contact/general-inquiries/">send us a message</a>.'),
    array('When rules are broken', 'If a rule is broken, we first talk with the student. Next, we may give a written warning. If problems continue, the student may have to leave the course.'),
    array('Parents and guardians', 'We ask parents and guardians to support their child in their studies, and to be contactable by the school.'),
));
