<?php

/**
 * Title: Volunteer copy
 * Slug: svlti/content-volunteer
 * Inserter: false
 * Description: Starter content for the Volunteer page (Tools > SVLTI Site Setup). Wording from SVLTI, December 2026.
 */

defined('ABSPATH') || exit;

$svlti_roles = array(
    'English teaching'     => 'Help in our English classes. Practise speaking with students and help them read.',
    'Computer skills'      => 'Help students practise Microsoft Office and basic computer skills.',
    'Hospitality mentoring' => 'Guide students at our food kiosk. When the guesthouse and cafeteria labs open, guide students there too.',
    'Others'               => 'Help with office work, managing projects, fundraising or imparting other skills.',
);
?>
<!-- wp:group {"className":"svlti-copy"} -->
<div class="wp-block-group svlti-copy">
<!-- wp:paragraph -->
<p>You can volunteer in different roles. You will work with our Cambodian staff. You can teach English, share computer skills, mentor hospitality students or help with building projects. Our needs can change, so please talk with us. We can discuss how you can share your skills or help.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Roles</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"svlti-copy-cards"} -->
<div class="wp-block-group svlti-copy-cards">
<?php foreach ($svlti_roles as $svlti_role => $svlti_text) : ?>
<!-- wp:group {"className":"svlti-copy-card"} -->
<div class="wp-block-group svlti-copy-card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html($svlti_role); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html($svlti_text); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"svlti-copy"} -->
<div class="wp-block-group svlti-copy">
<!-- wp:paragraph -->
<p>Our Cambodian teachers and staff lead each class. Volunteers may support roles like intensive classes and lesson plans, or provide mentorship to teachers and students.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
