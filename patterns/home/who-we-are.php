<?php

/**
 * Title: Home: who we are
 * Slug: svlti/home-who-we-are
 * Categories: featured
 * Description: Who SVLTI is, with its reach in numbers. Wording from SVLTI, December 2026.
 */

defined('ABSPATH') || exit;

// Words and figures: Pages > Home Page Text.
?>

<!-- wp:html -->
<section id="who-we-are" class="home-who" aria-labelledby="home-who-title">
    <div class="home-who__text reveal">
        <p class="home-eyebrow">Who we are</p>
        <h2 id="home-who-title" class="home-section-title"><?php echo esc_html(svlti_home_text('who_title')); ?></h2>
        <?php echo svlti_home_paragraphs('who_text'); // phpcs:ignore WordPress.Security.EscapeOutput -- escapes its text. ?>
    </div>
    <dl class="home-facts" data-reveal-stagger>
        <?php foreach (svlti_lines(svlti_home_text('facts')) as $svlti_fact) : ?>
        <div class="home-fact">
            <dt><?php echo esc_html($svlti_fact[1]); ?></dt>
            <dd><?php echo esc_html($svlti_fact[0]); ?></dd>
        </div>
        <?php endforeach; ?>
    </dl>
</section>
<!-- /wp:html -->
