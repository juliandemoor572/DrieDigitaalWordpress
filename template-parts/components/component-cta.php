<?php
$link = $args['data']['link'] ?? get_sub_field('cta_style');
$style = $args['data']['style'] ?? get_sub_field('cta_style') ?? 'primary'; // optioneel
$avatars = $args['data']['avatars'] ?? get_sub_field('cta_avatars');
$color = $args['data']['color'] ?? get_sub_field('cta_color');
$icon = $args['data']['icon'] ?? '';
$emoji = $args['data']['emoji'] ?? '';
?>

<?php
if ($link) {
    $link_url    = $link['url'];
    $link_title  = $link['title'];
    $link_target = $link['target'] ?? '_self';

    $has_avatars = !empty($avatars);

    $btn_wrapper_class = 'btn-wrapper';
    if ($has_avatars) {
        $btn_wrapper_class .= ' btn-wrapper--avatars';
    }
?>
    <div class="<?php echo esc_attr($btn_wrapper_class) ?>">
        <?php if ($has_avatars): ?>
            <div class="avatars">
                <?php foreach ($avatars as $avatar): ?>
                    <div class="avatar">
                        <?php if ($emoji): ?>
                            <span class="avatar__emoji h2"><?php echo $emoji ?></span>
                        <?php endif; ?>
                        <img src="<?php echo esc_url($avatar['url']); ?>" alt="<?php echo esc_attr($avatar['alt'] ?? ''); ?>" class="avatar__img">
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif; ?>
        <a class="btn btn--<?php echo esc_attr($style) ?> <?php echo $color ?>" href="<?php echo esc_url($link_url) ?>" target="<?php echo esc_attr($link_target); ?>">
            <span> <?php echo esc_html($link_title); ?> </span>
            <?php if ($icon) echo $icon ?>
        </a>
    </div>
<?php } ?>