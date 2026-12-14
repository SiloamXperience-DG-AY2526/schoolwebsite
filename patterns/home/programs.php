<?php

/**
 * Title: Home: programs
 * Slug: svlti/home-programs
 * Categories: featured
 * Description: SVLTI's seven programs. A program links to its course page once that course is published. Wording from SVLTI, December 2026.
 */

defined('ABSPATH') || exit;

// Title, description ('' = not supplied yet, so only the title shows), slug of the matching course.
$svlti_programs = array(
    array('Character Development and Foundational Skills', '', 'character-development-and-foundational-skills'),
    array('English', 'Speak, read and write the English you need at work.', 'english'),
    array('Computer Literacy', 'Use a computer, write documents, make spreadsheets and use the internet safely.', 'computer-literacy'),
    array('Hospitality and Tourism', 'Front-of-house and concierge operations, food and beverage (F&B) and mixology, event management and digital innovation.', 'hospitality-and-tourism'),
    array('Food and Beverage Preparation', 'Technical culinary abilities, safety compliance and operational organisation.', 'food-and-beverage-preparation'),
    array('Beauty and Personal Wellness', 'Build skills for beauty and wellness work.', 'beauty-and-personal-wellness'),
    array('Business and Retail', 'Customer service, selling and shop skills, as well as omnichannel storefront and e-commerce operations.', 'business-and-retail'),
);
?>

<!-- wp:html -->
<section class="home-programs" aria-labelledby="home-programs-title">
    <p class="home-eyebrow">Programs</p>
    <h2 id="home-programs-title" class="home-section-title reveal">Students learn by doing</h2>
    <p class="home-programs__lead">Each program will be taught in our classrooms, training rooms and learning labs, with both practical and on-the-job training. Training is planned to start in 2027.</p>
    <ul class="svlti-hub-links" data-reveal-stagger>
        <?php
        foreach ($svlti_programs as $svlti_program) :
            $svlti_course = post_type_exists('course') ? get_page_by_path($svlti_program[2], OBJECT, 'course') : null;
            $svlti_url    = $svlti_course && 'publish' === $svlti_course->post_status ? get_permalink($svlti_course) : '';
            $svlti_tag    = $svlti_url ? 'a' : 'div';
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
