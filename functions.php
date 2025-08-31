<?php

/**
 * driedigitaal functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package driedigitaal
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

// ===================================================
// ENQUEUE SCRIPTS & STYLES
// ===================================================
function driedigitaal_styles()
{
	// Styles
	wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
	// wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css');

	wp_enqueue_style('normalize', get_template_directory_uri() . '/assets/css/normalize.css', [], _S_VERSION);
	wp_enqueue_style('styleguide', get_template_directory_uri() . '/assets/css/styleguide.css', [], _S_VERSION);
	wp_enqueue_style('components', get_template_directory_uri() . '/assets/css/theme.css', [], _S_VERSION);
	// wp_enqueue_style('normalize', get_theme_file_uri('css/normalize.css'));
	// wp_enqueue_style('styleguide', get_theme_file_uri('css/styleguide.css'));
	// wp_enqueue_style('components', get_theme_file_uri('css/components.css'));
	wp_enqueue_style('driedigitaal-style', get_stylesheet_uri(), [], _S_VERSION);
}
add_action('wp_enqueue_scripts', 'driedigitaal_styles');

function driedigitaal_scripts()
{
	// Scripts
	wp_deregister_script('jquery');
	wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js', [], null, true);
	wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], null, true);
	wp_enqueue_script('gsapScrollTrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', [], null, true);
	wp_enqueue_script('swiper', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js', [], null, true);
	wp_enqueue_script('lenis', 'https://unpkg.com/@studio-freight/lenis@1.0.36/dist/lenis.min.js', [], null, true);
	wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js', [], null, true);


	// Theme Scripts
	wp_enqueue_script('driedigitaal', get_template_directory_uri() . '/js/driedigitaal.js', [], _S_VERSION, true);
}
add_action('wp_enqueue_scripts', 'driedigitaal_scripts');

// ===================================================
// THEME SUPPORTS
// ===================================================
register_nav_menus(
	array(
		'header-menu' => __('Header Menu'),
		'utility-menu' => __('utility Menu'),
	)
);
