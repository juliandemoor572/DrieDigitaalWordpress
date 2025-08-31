<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package driedigitaal
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php wp_body_open(); ?>

	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'driedigitaal'); ?></a>

		<header id="masthead" class="site-header site-header--scrolled">
			<div class="container">
				<div class="site-header__wrapper">
					<a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/driedigitaal-logo.svg" alt="">
					</a>
					<button id="navbar-toggle" class="site-header__toggler navbar-toggler btn btn--primary white icon" type="button">
						=
					</button>
					<?php get_template_part('template-parts/header/site', 'nav'); ?>
				</div>
			</div>
		</header>