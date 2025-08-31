<?php

/**
 * Template Name: Front Page
 * Description: Een custom template voor de homepage.
 */
get_header();
?>

<main id="primary" class="site-main">

	<?php
	$homepage_id = get_option('page_on_front'); // ID van de homepage
	?>

	<?php
	get_template_part('template-parts/components/component-header', null, [
		'data' => [
			'title' => get_field('homepage_header_title', $homepage_id),
			'subtitle' => get_field('homepage_header_subtitle', $homepage_id),
			'cta' => get_field('homepage_header_cta', $homepage_id),
		]
	]);

	get_template_part('template-parts/components/component-target_groups',  null, [
		'data' => [
			'target_groups' => get_field('target_groups', $homepage_id),
		]
	]);

	get_template_part('template-parts/components/component-events', null, [
		'data' => [
			'title' => get_field('events_title', $homepage_id),
			'cta' => get_field('events_cta', $homepage_id)
		]
	]);
	?>

</main><!-- #main -->

<?php
get_footer();
