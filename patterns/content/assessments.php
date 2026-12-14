<?php

/**
 * Title: Assessments copy
 * Slug: svlti/content-assessments
 * Inserter: false
 * Description: Starter content for the Assessments page (Tools > SVLTI Site Setup). Each "Details" block is one accordion item.
 */

defined('ABSPATH') || exit;

echo svlti_details_markup(array( // phpcs:ignore WordPress.Security.EscapeOutput -- escapes its parts.
    array('How we test', 'We use practical tests, written or spoken checks, and your teacher watching you work. Each test counts for a percentage of your result.'),
    array('Attendance', 'To receive a certificate, you must attend all classes. If you are unable to attend a certain number of classes, you may not be able to pass the class.'),
    array('Your certificate', 'If you pass, you receive a certificate. It shows your name, the course and the date.'),
));
