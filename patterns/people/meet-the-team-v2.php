<?php
/**
 * Title: Meet the Team Grid
 * Slug: svlti/meet-the-team-v2
 */

defined('ABSPATH') || exit;
wp_enqueue_script('svlti-team-modal'); // only pages that show the team grid
?>

<!-- wp:group {"className":"py-12 sm:py-16 lg:py-20","layout":{"type":"constrained"}} -->
<div class="wp-block-group py-12 sm:py-16 lg:py-20">

    <!-- wp:group {"className":"max-w-6xl mx-auto px-4 sm:px-6","layout":{"type":"constrained"}} -->
    <div class="wp-block-group max-w-6xl mx-auto px-4 sm:px-6">

        <?php
        // Group names and their order come from the Team "Level" field choices
        // (edit in ACF > Team Member > Level). Anyone without a level goes in the last group.
        $level_field = function_exists('get_field_object') ? get_field_object('field_79e0f3242f5d6') : null;
        $tiers = (is_array($level_field) && !empty($level_field['choices'])) ? $level_field['choices'] : ['member' => 'Team'];
        $last_tier = array_key_last($tiers);
        $grouped = array_fill_keys(array_keys($tiers), []);

        $team_query = new WP_Query([
            'post_type'      => 'team-member',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ]);

        foreach ($team_query->posts as $member) {
            $level = svlti_field('team_level', $member->ID);
            $grouped[isset($tiers[$level]) ? $level : $last_tier][] = $member->ID;
        }
        wp_reset_postdata();

        if (!$team_query->have_posts()) :
            echo svlti_empty_state('Introductions to our team are coming soon.', svlti_page_url('about/our-story'), 'Read our story', 'text-center'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
        endif;

        foreach ($tiers as $level => $tier_label) :
            if (empty($grouped[$level])) continue;
        ?>
        <section class="team-tier" aria-labelledby="team-tier-<?= esc_attr($level) ?>">
            <h2 data-reveal id="team-tier-<?= esc_attr($level) ?>" class="team-tier__title"><?= esc_html($tier_label) ?></h2>

            <div class="team-tier__row" data-reveal-stagger>
            <?php
            $dialogs = '';
            foreach ($grouped[$level] as $post_id) :
                $name  = svlti_field('name', $post_id) ?: get_the_title($post_id);
                $role  = svlti_field('role', $post_id);
                $image = svlti_field('profile_image', $post_id); // image return format is Array
                $img_url = '';
                $img_alt = $name;

                if (is_array($image) && !empty($image['url'])) {
                    $img_url = $image['url'];
                    $img_alt = !empty($image['alt']) ? $image['alt'] : $name;
                } elseif (is_int($image)) {
                    // if return format = Image ID
                    $img_url = wp_get_attachment_image_url($image, 'full');
                    $img_alt = get_post_meta($image, '_wp_attachment_image_alt', true) ?: $name;
                }

                $bio         = svlti_field('bio', $post_id);
                $tagline     = trim((string) svlti_field('tagline', $post_id));
                $year_joined = svlti_field('year_joined', $post_id);
                $contact     = svlti_field('work_contact', $post_id);
                // Contact shows only when SVLTI has approved it (contact_public ticked).
                $show_contact = svlti_field('contact_public', $post_id) && is_email($contact);
                $dialog_id    = 'team-member-' . $post_id;
                $initial      = mb_strtoupper(mb_substr(trim($name), 0, 1));
            ?>
                <button type="button" class="team-card" aria-haspopup="dialog" data-team-dialog="<?= esc_attr($dialog_id) ?>">
                    <span class="team-card__photo">
                        <?php if ($img_url) : ?>
                        <img src="<?= esc_url($img_url) ?>" alt="<?= esc_attr($img_alt) ?>" />
                        <?php else : ?>
                        <span class="team-card__fallback" aria-hidden="true"><?= esc_html($initial) ?></span>
                        <?php endif; ?>
                    </span>
                    <span class="team-card__name"><?= esc_html($name) ?></span>
                    <?php if ($role) : ?>
                    <span class="team-card__role"><?= esc_html($role) ?></span>
                    <?php endif; ?>
                    <?php if ($tagline !== '') : ?>
                    <span class="team-card__tagline"><?= esc_html($tagline) ?></span>
                    <?php endif; ?>
                </button>

                <?php ob_start(); ?>
                <dialog id="<?= esc_attr($dialog_id) ?>" class="team-modal" aria-labelledby="<?= esc_attr($dialog_id) ?>-name">
                    <div class="team-modal__inner">
                        <button type="button" class="team-modal__close" data-team-close aria-label="Close profile">&times;</button>

                        <?php if ($img_url) : ?>
                        <img class="team-modal__photo" src="<?= esc_url($img_url) ?>" alt="<?= esc_attr($img_alt) ?>" />
                        <?php else : ?>
                        <span class="team-modal__photo team-card__fallback" aria-hidden="true"><?= esc_html($initial) ?></span>
                        <?php endif; ?>

                        <h2 id="<?= esc_attr($dialog_id) ?>-name" class="team-modal__name"><?= esc_html($name) ?></h2>

                        <?php if ($role) : ?>
                        <p class="team-modal__role"><?= esc_html($role) ?></p>
                        <?php endif; ?>

                        <?php if ($year_joined) : ?>
                        <p class="team-modal__meta">Joined <?= esc_html($year_joined) ?></p>
                        <?php endif; ?>

                        <div class="team-modal__bio">
                            <?= $bio || $tagline !== '' ? wpautop(esc_html($bio ?: $tagline)) : '<p>Profile coming soon.</p>' ?>
                        </div>

                        <?php if ($show_contact) : ?>
                        <p class="team-modal__meta">
                            <a href="<?= esc_url('mailto:' . $contact) ?>"><?= esc_html($contact) ?></a>
                        </p>
                        <?php endif; ?>
                    </div>
                </dialog>
                <?php $dialogs .= ob_get_clean(); ?>
            <?php endforeach; ?>
            </div>
            <?= wp_kses($dialogs, svlti_kses_dialog_tags()) // built above from escaped parts ?>
        </section>
        <?php endforeach; ?>

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->