<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package driedigitaal
 */

$payoff_text = get_field('footer_payoff_text', 'options');
$collage = get_field('footer_collage', 'options');
$primary_payoff_cta = get_field('footer_payoff_primary_cta', 'options');
$secondary_payoff_cta = get_field('footer_payoff_secondary_cta', 'options');

?>

<footer id="colophon" class="footer-main">
	<div class="container">
		<div class="backdrop"></div>

		<section class="footer-main__wrapper grid-12">
			<div class="footer-main__collage-wrapper">
				<section class="collage footer-main__collage">
					<span class="shape shape--red" aria-hidden="true"></span>
					<span class="shape shape--yellow" aria-hidden="true"></span>
					<span class="shape shape--green" aria-hidden="true"></span>

					<?php foreach ($collage as $index => $img): ?>
						<figure class="photo photo--<?php echo $index ?>">
							<img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt'] ?? ''); ?>"">
						</figure>

					<?php endforeach; ?>
				</section>
			</div>

			<div class=" footer-main__content">
				<h2 class="h2 footer-main__text"><?php echo esc_html($payoff_text) ?></h2>

				<div class="btn-container">
					<?php
					get_template_part('/template-parts/components/component-cta', null, [
						'data' => [
							'link' => $primary_payoff_cta['cta_link'] ?? null,
							'style' => $primary_payoff_cta['cta_style'] ?? 'primary',
							'avatars' => $primary_payoff_cta['cta_avatars'] ?? null,
							'color' => $primary_payoff_cta['cta_color'] ?? 'yellow',
							'emoji' => '👋🏻'
						]
					]);
					?>
					<?php
					get_template_part('/template-parts/components/component-cta', null, [
						'data' => [
							'link' => $secondary_payoff_cta['cta_link'] ?? null,
							'style' => $secondary_payoff_cta['cta_style'] ?? 'primary',
							'avatars' => $secondary_payoff_cta['cta_avatars'] ?? null,
							'color' => $secondary_payoff_cta['cta_color'] ?? 'yellow',
						]
					]);
					?>
				</div>
			</div>
		</section>
	</div>

	<div class="footer-sub grid-12">
		<div class="backdrop"></div>
		<div class="container footer-sub__container">
			<nav class="footer-sub__nav">
				<ul class="footer-sub__nav-list unstyled">
					<li>
						<a href="#" class="nav-list__link">Algemene voorwaarden</a>
					</li>
					<li>
						<a href="#" class="nav-list__link">Privacy & cookies</a>
					</li>
					<li>
						<a href="#" class="nav-list__link">Disclaimer</a>
					</li>
					<li>
						<a href="#" class="nav-list__link">Branding & website door drie digitaal</a>
					</li>
				</ul>
			</nav>
		</div>

	</div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>