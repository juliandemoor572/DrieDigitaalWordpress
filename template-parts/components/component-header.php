<?php
$title = $args['data']['title'];
$subtitle = $args['data']['subtitle'];
$cta = $args['data']['cta'];
?>

<section class="section section--homepage-header">
    <div class="container">
        <div class="homepage-header__backdrop"></div>
        <div class="homepage-header__video">
            <div class="overlay"></div>
            <video autoplay muted loop playsinline>
                <source src="<?php echo get_template_directory_uri(); ?>/assets/images/driedigitaalvideo.mp4" type="video/mp4">
            </video>
        </div>

        <div class="homepage-header__wrapper grid-12">
            <div class="homepage-header__content">
                 <?php if ($title): ?>
                    <h1 class="h1"><?php echo esc_html($title); ?></h1>
                <?php endif; ?>

                <?php if ($subtitle): ?>
                    <p class="h2"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>

            <?php
            get_template_part('/template-parts/components/component-cta', null, [
                'data' => [
                    'link' => $cta['cta_link'] ?? null,
                    'style' => $cta['cta_style'] ?? 'primary',
                    'avatars' => $cta['cta_avatars'] ?? null,
                    'color' => $cta['cta_color'] ?? 'yellow',
                ]
            ]);
            ?>
        </div>

    </div>
</section>