<?php defined('ABSPATH') || exit;
$p = $args['post'];
$m = fn (string $k) => get_post_meta($p->ID, $k, true);
?>
<article class="card">
    <a href="<?php echo esc_url(get_permalink($p)); ?>">
        <div class="card__img"><?php echo get_the_post_thumbnail($p, 'full', ['loading' => 'lazy']); ?></div>
        <div class="card__head">
            <h3><?php echo esc_html(get_the_title($p)); ?></h3>
            <strong>$<?php echo esc_html(number_format((float) $m('price'))); ?></strong>
        </div>
    </a>
    <?php get_template_part('parts/chips', null, ['id' => $p->ID]); ?>
</article>
