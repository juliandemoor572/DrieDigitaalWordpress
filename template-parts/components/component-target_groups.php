<?php
$target_groups = $args['data']['target_groups'];
?>

<?php if ($target_groups): ?>
    <section class="section section--target-groups">
        <div class="container">
            <div class="target-groups__wrapper tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <?php foreach ($target_groups as $index => $target_group):
                        $name = $target_group['target_group_name'];
                    ?>
                        <li class="nav-item" role="presentation">
                            <button class="btn nav-link <?php echo $index === 0 ? ' active' : ''; ?>" id="tab-<?php echo $index ?>-tab" data-bs-toggle="tab" data-bs-target="#tab-<?php echo $index ?>"
                                type="button" role="tab" aria-controls="tab-<?php echo $index ?>" aria-selected="true">
                                <?php echo $name ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="tabs__content-container tab-content">
                    <?php foreach ($target_groups as $index => $target_group):

                        $title = $target_group['target_group_title'];
                        $subtitle = $target_group['target_group_subtitle'];

                        $cta_bottom = $target_group['target_group_cta_bottom'];
                    ?>

                        <div class="target-group tabs__content-box tab-pane <?php echo $index === 0 ? 'active' : ''; ?>" id="tab-<?php echo $index ?>" role="tabpanel" aria-labelledby="tab-<?php echo $index ?>-tab">
                            <div class="target-groups__img">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/target_groups.png" alt="">
                            </div>

                            <div class="target-groups__content">
                                <h2 class="h2 target-groups__title"><?php echo $title ?></h2>
                                <?php if (!empty($target_group['target_group_usps'])) : ?>
                                    <ul class="target-groups__usps checked">
                                        <?php foreach ($target_group['target_group_usps'] as $usp):
                                            $text = $usp['target_group_usp'];
                                        ?>
                                            <li> <?php echo $text ?></li>
                                        <?php endforeach; ?>

                                    </ul>
                                <?php endif; ?>

                                <?php if (!empty($target_group['target_group_ctas'])) : ?>
                                    <ul class="target-groups__ctas unstyled">
                                        <?php foreach ($target_group['target_group_ctas'] as $cta):
                                        ?>
                                            <li class="target-groups__cta">
                                                <?php
                                                get_template_part('/template-parts/components/component-cta', null, [
                                                    'data' => [
                                                        'link' => $cta['cta_link'] ?? null,
                                                        'style' => $cta['cta_style'] ?? 'primary',
                                                        'color' => $cta['cta_color'] ?? 'yellow',
                                                        'icon' => ' <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4688 7.88281L9.28125 13.7891C8.92969 14.1055 8.40234 14.1055 8.08594 13.7539C7.76953 13.4023 7.76953 12.875 8.12109 12.5586L12.7969 8.09375H0.84375C0.351562 8.09375 0 7.74219 0 7.25C0 6.79297 0.351562 6.40625 0.84375 6.40625H12.7969L8.12109 1.97656C7.76953 1.66016 7.76953 1.09766 8.08594 0.78125C8.40234 0.429688 8.96484 0.429688 9.28125 0.746094L15.4688 6.65234C15.6445 6.82812 15.75 7.03906 15.75 7.25C15.75 7.49609 15.6445 7.70703 15.4688 7.88281Z" /></svg>'
                                                    ]
                                                ]);
                                                ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>

                            <?php
                            get_template_part('/template-parts/components/component-cta', null, [
                                'data' => [
                                    'link' => $cta_bottom['cta_link'] ?? null,
                                    'style' => $cta_bottom['cta_style'] ?? 'primary',
                                    'color' => $cta_bottom['cta_color'] ?? 'yellow',
                                    'avatars' => $cta_bottom['cta_avatars'] ?? null,
                                ]
                            ]);
                            ?>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
        </div>
    </section>
<?php endif; ?>