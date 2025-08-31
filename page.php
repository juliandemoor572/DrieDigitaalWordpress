<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package driedigitaal
 */

get_header();
?>

	<main id="primary" class="site-main">

			<?php get_template_part('./template-parts/components/component-header', null, [
        'data' => [
            'title'      => get_field('homepage_header_title'),
            'subtitle'   => get_field('history_subtitle'),
            'text'       => get_field('history_text'),
            'video'      => get_field('history_video-embed'),
            'video_link' => get_field('history_video'),
        ]
    ]); ?>

			<?php get_template_part('/template-parts/components/component-target_groups'); ?>

			<!-- <?php get_template_part('/template-parts/components/component-events'); ?> -->

	</main><!-- #main -->

<?php
get_footer();
