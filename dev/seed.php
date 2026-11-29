<?php
// Dev-only seed: PRD page tree + sample posts. All text is marked SAMPLE.
// Runs inside WordPress Playground (see dev/blueprint.json). Safe to re-run.

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'blogname', 'SVLTI (local sample site)' );
update_option( 'blog_public', 1 );

// Make sure ACF JSON post types are registered before inserting.
do_action( 'init' );

function svlti_seed_page( $title, $slug, $parent_id = 0, $template = '' ) {
	$existing = get_page_by_path( $parent_id ? get_post_field( 'post_name', $parent_id ) . '/' . $slug : $slug );
	if ( $existing ) {
		return $existing->ID;
	}
	$id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_parent'  => $parent_id,
		'post_content' => '<!-- wp:paragraph --><p>SAMPLE TEXT: placeholder body for ' . esc_html( $title ) . '.</p><!-- /wp:paragraph -->',
	) );
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return $id;
}

// Template names: only those that exist today (hub, accordion). Slug-based
// templates (page-courses, page-milestones, page-internships) apply automatically.
$tree = array(
	array( 'About Us', 'about', 'hub', array(
		array( 'Our Story', 'our-story' ),
		array( 'Mission, Vision & Values', 'mission-vision-values' ),
		array( 'Milestones', 'milestones' ),
		array( 'Our People', 'our-people' ),
	) ),
	array( 'Get Involved', 'get-involved', 'hub', array(
		array( 'Donate', 'donate' ),
		array( 'Volunteer', 'volunteer' ),
	) ),
	array( 'Student Curriculum', 'curriculum', 'hub', array(
		array( 'Course Catalogue', 'courses' ),
		array( 'Policies', 'policies', 'accordion' ),
		array( 'Student Conduct', 'student-conduct' ),
		array( 'Assessments', 'assessments' ),
		array( 'Fees', 'fees' ),
	) ),
	array( 'Resources', 'resources', 'hub', array(
		array( 'Internship Opportunities', 'internships' ),
		array( 'Events', 'events' ),
		array( 'News', 'news' ),
	) ),
	array( 'Contact Us', 'contact', 'hub', array(
		array( 'General Inquiries', 'general-inquiries', 'contact' ),
		array( 'Our Location', 'location', 'find-us' ),
	) ),
);
foreach ( $tree as $top ) {
	$pid = svlti_seed_page( $top[0], $top[1], 0, $top[2] );
	foreach ( $top[3] as $c ) {
		svlti_seed_page( $c[0], $c[1], $pid, $c[2] ?? '' );
	}
}

function svlti_seed_post( $type, $title, $meta = array(), $content = '' ) {
	if ( ! post_type_exists( $type ) ) {
		return;
	}
	$exists = get_posts( array( 'post_type' => $type, 'title' => $title, 'post_status' => 'any', 'numberposts' => 1 ) );
	if ( $exists ) {
		return;
	}
	$id = wp_insert_post( array(
		'post_type'    => $type,
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => '<!-- wp:paragraph --><p>' . ( $content ?: 'SAMPLE TEXT: placeholder content, not real SVLTI information.' ) . '</p><!-- /wp:paragraph -->',
		'post_excerpt' => 'SAMPLE TEXT: short summary.',
	) );
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
}

for ( $i = 1; $i <= 3; $i++ ) {
	svlti_seed_post( 'course', "SAMPLE Course $i", array(
		'course_title'  => "SAMPLE Course $i",
		'excerpt'       => 'SAMPLE TEXT: course summary.',
		'certification' => 'SAMPLE certificate',
		'learning_mode' => 'Online',
		'duration_pt_1' => 4 * $i,
		'duration_pt_2' => 'weeks',
	) );
	svlti_seed_post( 'team-member', "SAMPLE Team Member $i", array(
		'name' => "SAMPLE Person $i",
		'role' => 'SAMPLE role',
		'bio'  => 'SAMPLE TEXT: biography.',
	) );
	svlti_seed_post( 'milestone', "SAMPLE Milestone $i", array(
		'period_label' => 'SAMPLE ' . ( 2020 + $i ),
		'start_year'   => 2020 + $i,
		'end_year'     => 2020 + $i,
		'status'       => 'completed',
		'summary'      => 'SAMPLE TEXT: milestone summary.',
	) );
	svlti_seed_post( 'upcoming-events', "SAMPLE Event $i", array(
		'event_title'    => "SAMPLE Event $i",
		'event_location' => 'SAMPLE venue',
		'event_start'    => gmdate( 'Y-m-d H:i:s', strtotime( "+$i month" ) ),
		'event_end'      => gmdate( 'Y-m-d H:i:s', strtotime( "+$i month +2 hours" ) ),
	) );
	svlti_seed_post( 'job', "SAMPLE Internship $i", array(
		'company_name' => 'SAMPLE Company',
		'location'     => 'SAMPLE location',
		'salary'       => 'SAMPLE stipend',
		'is_featured'  => $i === 1 ? 1 : 0,
	) );
	svlti_seed_post( 'blogs', "SAMPLE News Article $i", array( 'author' => 'SAMPLE Author' ) );
	svlti_seed_post( 'volunteer-project', "SAMPLE Volunteer Project $i", array(
		'location' => 'SAMPLE location',
		'slots'    => 5,
		'tasks'    => 'SAMPLE tasks',
	) );
}

flush_rewrite_rules( false );

// Rank Math: mark the setup wizard as done (note: in Playground it still prints no head tags or sitemap, see dev/README.md).
update_option( 'rank_math_is_configured', true );
update_option( 'rank_math_wizard_completed', true );
