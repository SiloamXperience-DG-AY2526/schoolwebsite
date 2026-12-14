<?php

/**
 * Title: Policies copy
 * Slug: svlti/content-policies
 * Inserter: false
 * Description: Starter content for the Policies page (Tools > SVLTI Site Setup). Each "Details" block is one accordion item.
 */

defined('ABSPATH') || exit;

// Team's starter text. SVLTI has not approved its policies yet (December 2026).
echo svlti_details_markup([
    ['Safeguarding', "Your child's safety comes first. Our staff are trained to protect children, listen carefully, and act quickly if there is a concern. We always put wellbeing at the heart of what we do."],
    ['Uniform', "Uniform helps children feel part of the school family. We ask families to support our dress code. If you have difficulties, please talk to us — we're here to help."],
    ['Inclusion', 'Every child belongs here. We celebrate differences and support every learner. Our goal is for each child to feel valued and succeed.'],
    ['Behaviour & Respect', 'We believe in kindness, respect, and responsibility. Good choices are celebrated. When mistakes happen, we guide children to make things right.'],
    ['Homework', 'Homework gives children a chance to practice and share learning at home. It should be clear, useful, and not overwhelming. We encourage families to take part when possible.'],
]); // phpcs:ignore WordPress.Security.EscapeOutput -- escapes its parts.
