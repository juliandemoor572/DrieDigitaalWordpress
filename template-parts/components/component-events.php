<?php

$title = $args['data']['title'] ?? get_field('events_title');
$cta = $args['data']['cta'] ?? get_field('events_cta');

$events_query = new WP_Query([
    'post_type' => 'events',
    'posts_per_page' => 8,
    'orderby' => 'date',
    'order' => 'ASC',
]);
?>

<section class="section section--events">
    <div class="container">
        <div class="events__header">
            <h2 class="h2"><?php echo $title ?></h2>

            <nav class="events__nav">
                <div class="desktop-only">

                    <?php
                    get_template_part('/template-parts/components/component-cta', null, [
                        'data' => [
                            'link' => $cta['cta_link'] ?? null,
                            'style' => $cta['cta_style'] ?? 'primary',
                            'color' => $cta['cta_color'] ?? 'yellow',
                        ]
                    ]);
                    ?>
                </div>

                <div class="swiper__navigation">
                    <button class="swiper-button-prev btn btn--primary white ">
                        <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.4688 7.88281L9.28125 13.7891C8.92969 14.1055 8.40234 14.1055 8.08594 13.7539C7.76953 13.4023 7.76953 12.875 8.12109 12.5586L12.7969 8.09375H0.84375C0.351562 8.09375 0 7.74219 0 7.25C0 6.79297 0.351562 6.40625 0.84375 6.40625H12.7969L8.12109 1.97656C7.76953 1.66016 7.76953 1.09766 8.08594 0.78125C8.40234 0.429688 8.96484 0.429688 9.28125 0.746094L15.4688 6.65234C15.6445 6.82812 15.75 7.03906 15.75 7.25C15.75 7.49609 15.6445 7.70703 15.4688 7.88281Z" />
                        </svg>
                    </button>
                    <button class="swiper-button-next btn btn--primary white">
                        <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M15.4688 7.88281L9.28125 13.7891C8.92969 14.1055 8.40234 14.1055 8.08594 13.7539C7.76953 13.4023 7.76953 12.875 8.12109 12.5586L12.7969 8.09375H0.84375C0.351562 8.09375 0 7.74219 0 7.25C0 6.79297 0.351562 6.40625 0.84375 6.40625H12.7969L8.12109 1.97656C7.76953 1.66016 7.76953 1.09766 8.08594 0.78125C8.40234 0.429688 8.96484 0.429688 9.28125 0.746094L15.4688 6.65234C15.6445 6.82812 15.75 7.03906 15.75 7.25C15.75 7.49609 15.6445 7.70703 15.4688 7.88281Z" />
                        </svg>
                    </button>
                </div>

            </nav>
        </div>
    </div>
    <div class="container">
        <div class="backdrop"></div>

        <div class="events__wrapper">
            <div class="swiper swiper--events">
                <div class="swiper-wrapper">
                    <?php if ($events_query->have_posts()): ?>
                        <?php while ($events_query->have_posts()): $events_query->the_post();
                            $title = get_field('event_title');
                            $date = get_field('event_date');
                            $speaker = get_field('event_speaker');
                            $speaker_img = get_field('event_speaker_img');
                        ?>
                            <div class="swiper-slide">
                                <a href="#" class="event">
                                    <div class="event__divider"></div>
                                    <div class="event__content">
                                        <div class="avatar">
                                            <?php
                                            if ($speaker_img):
                                            ?>
                                                <img src="<?php echo esc_url($speaker_img['url']); ?>" alt="<?php echo esc_attr($speaker_img['alt']); ?>" class="avatar__img">
                                            <?php endif; ?>
                                        </div>
                                        <div class="tag">
                                            <span> 🗓️ <?php echo esc_html($date) ?></span>
                                        </div>

                                        <h3 class="h3"><?php echo esc_html($title) ?></h3>
                                        <p>Met <?php echo esc_html($speaker) ?></p>

                                        <svg class="event__icon" width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15.4688 7.88281L9.28125 13.7891C8.92969 14.1055 8.40234 14.1055 8.08594 13.7539C7.76953 13.4023 7.76953 12.875 8.12109 12.5586L12.7969 8.09375H0.84375C0.351562 8.09375 0 7.74219 0 7.25C0 6.79297 0.351562 6.40625 0.84375 6.40625H12.7969L8.12109 1.97656C7.76953 1.66016 7.76953 1.09766 8.08594 0.78125C8.40234 0.429688 8.96484 0.429688 9.28125 0.746094L15.4688 6.65234C15.6445 6.82812 15.75 7.03906 15.75 7.25C15.75 7.49609 15.6445 7.70703 15.4688 7.88281Z" />
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>

                    <?php else: ?>
                        <div class="swiper-slide">
                            <p>Geen events gevonden.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="events__footer mobile-only">
        <div class="container">
            <?php
            get_template_part('/template-parts/components/component-cta', null, [
                'data' => [
                    'link' => $cta['cta_link'] ?? null,
                    'style' => $cta['cta_style'] ?? 'primary',
                    'color' => $cta['cta_color'] ?? 'yellow',
                ]
            ]);
            ?>
        </div>
    </div>
</section>