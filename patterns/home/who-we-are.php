<?php

/**
 * Title: Home: who we are
 * Slug: svlti/home-who-we-are
 * Categories: featured
 * Description: Who SVLTI is, with its reach in numbers. Wording from SVLTI, December 2026.
 */

defined('ABSPATH') || exit;

// Number (or range) => what it counts.
$svlti_facts = array(
    array('20+', 'villages reached by our work'),
    array('6,000–7,000', 'households in those villages'),
    array('20,000+', 'people in those villages'),
    array('200', 'students a year is our enrolment aim'),
);
?>

<!-- wp:html -->
<section id="who-we-are" class="home-who" aria-labelledby="home-who-title">
    <div class="home-who__text reveal">
        <p class="home-eyebrow">Who we are</p>
        <h2 id="home-who-title" class="home-section-title">A vocational school being built in Kampong Thom, Cambodia</h2>
        <p>Siloam Vocational and Life Skills Training Institute (SVLTI) will train youth and women in hospitality, tourism, food, retail and wellness skills. It is slated to open in 2027. While we build, we already run English, leadership and computer literacy classes for youth in our temporary training facility.</p>
        <p>The institute supports vocational skills, the tourism workforce, jobs for rural youth and the empowerment of women. Students will train in four planned learning labs: a hostel, an open space cafeteria, a multipurpose hall and a retail space.</p>
        <p>Located in The Learners’ Village, SVLTI is run by Cambodian staff at the Siloam Mission &amp; Development Cambodia Organisation (SMDCO), which is registered with the Ministry of Interior (No. 4202/Brokor). SiloamXperience Outreach Limited (SOL) in Singapore supports our work.</p>
    </div>
    <dl class="home-facts" data-reveal-stagger>
        <?php foreach ($svlti_facts as $svlti_fact) : ?>
        <div class="home-fact">
            <dt><?php echo esc_html($svlti_fact[1]); ?></dt>
            <dd><?php echo esc_html($svlti_fact[0]); ?></dd>
        </div>
        <?php endforeach; ?>
    </dl>
</section>
<!-- /wp:html -->
