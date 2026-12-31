<?php defined('ABSPATH') || exit; ?>
<ol class="services__list">
    <?php foreach (lobera_posts('service') as $i => $s) :
        if ($s->ID === ($args['exclude'] ?? 0)) { continue; } ?>
        <li class="service<?php echo $i === 0 ? ' is-open' : ''; ?>">
            <a href="<?php echo esc_url(get_permalink($s)); ?>">
                <?php echo get_the_post_thumbnail($s, 'full', ['loading' => 'lazy', 'class' => 'service__img']); ?>
                <span class="service__num"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
                <span class="service__body">
                    <span class="service__title"><?php echo esc_html(get_the_title($s)); ?></span>
                    <span class="service__text"><?php echo esc_html(wp_strip_all_tags($s->post_content)); ?></span>
                </span>
                <span class="service__date"><?php echo esc_html(get_the_date('j F Y', $s)); ?></span>
                <span class="service__arrow"><?php echo lobera_icon('arrow'); ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ol>
