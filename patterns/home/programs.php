<?php

/**
 * Title: Home: programs
 * Slug: svlti/home-programs
 * Categories: featured
 * Description: SVLTI's seven programs. A program links to its course page once that course is published. Wording from SVLTI, December 2026.
 */

defined('ABSPATH') || exit;

// Words: Pages > Home Page Text. A program links to the published course with the same title.
$svlti_courses = array();
if (post_type_exists('course')) {
    foreach (get_posts(array('post_type' => 'course', 'post_status' => 'publish', 'numberposts' => -1)) as $svlti_course) {
        $svlti_courses[strtolower($svlti_course->post_title)] = get_permalink($svlti_course);
    }
}
?>

<!-- wp:html -->
<section class="home-programs" aria-labelledby="home-programs-title">
    <p class="home-eyebrow">Programs</p>
    <h2 id="home-programs-title" class="home-section-title reveal"><?php echo esc_html(svlti_home_text('programs_title')); ?></h2>
    <p class="home-programs__lead"><?php echo nl2br(esc_html(svlti_home_text('programs_lead'))); ?></p>
    <ul class="svlti-hub-links" data-reveal-stagger>
        <?php
        foreach (svlti_lines(svlti_home_text('programs')) as $svlti_program) :
            $svlti_url = $svlti_courses[strtolower($svlti_program[0])] ?? '';
            $svlti_tag = $svlti_url ? 'a' : 'div';
            ?>
        <li class="svlti-hub-card">
            <<?php echo esc_html($svlti_tag); ?> class="svlti-hub-card__link<?php echo $svlti_url ? '' : ' is-static'; ?>"<?php if ($svlti_url) : ?> href="<?php echo esc_url($svlti_url); ?>"<?php endif; ?>>
                <span class="svlti-hub-card__title"><?php echo esc_html($svlti_program[0]); ?></span>
                <?php if ('' !== $svlti_program[1]) : ?>
                <span class="svlti-hub-card__desc"><?php echo esc_html($svlti_program[1]); ?></span>
                <?php endif; ?>
            </<?php echo esc_html($svlti_tag); ?>>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
<!-- /wp:html -->
