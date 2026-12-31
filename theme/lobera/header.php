<?php defined('ABSPATH') || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site">
<header class="nav">
    <?php if (has_custom_logo()) : the_custom_logo(); else : ?>
        <a class="nav__logo" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
    <?php endif; ?>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu"><?php echo lobera_icon('menu'); ?></button>
    <nav class="nav__menu" id="menu">
        <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'lobera_menu_fallback']); ?>
    </nav>
    <?php if (lobera_text('signup_label')) : ?>
        <a class="nav__signup glass-hover" href="<?php echo esc_url(lobera_text('signup_url') ?: (get_option('users_can_register') ? wp_registration_url() : home_url('/#subscribe'))); ?>"><?php echo esc_html(lobera_text('signup_label')); ?></a>
    <?php endif; ?>
</header>
