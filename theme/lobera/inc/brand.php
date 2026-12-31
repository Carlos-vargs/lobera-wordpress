<?php
/** Icono de Lobera en lugar del logo de WordPress. Un "Icono del sitio" puesto en el panel tiene prioridad. */
defined('ABSPATH') || exit;

function lobera_asset(string $file): string {
    return esc_url(get_template_directory_uri() . "/assets/img/$file?v=" . wp_get_theme()->get('Version'));
}

function lobera_icons(): void {
    if (has_site_icon()) {
        return;
    }
    printf('<link rel="icon" href="%s" type="image/svg+xml">' . "\n", lobera_asset('icon.svg'));
    printf('<link rel="alternate icon" href="%s" sizes="32x32" type="image/png">' . "\n", lobera_asset('icon-32.png'));
    printf('<link rel="apple-touch-icon" href="%s">' . "\n", lobera_asset('icon-180.png'));
    echo '<meta name="theme-color" content="#17213d">' . "\n";
}
add_action('wp_head', 'lobera_icons');
add_action('admin_head', 'lobera_icons');
add_action('login_head', 'lobera_icons');

// /favicon.ico: WordPress redirige a su propio logo si no se intercepta.
add_action('do_faviconico', function () {
    if (!has_site_icon()) {
        wp_safe_redirect(lobera_asset('icon-32.png'));
        exit;
    }
});

add_action('admin_bar_menu', fn (WP_Admin_Bar $bar) => $bar->remove_node('wp-logo'), 999);

add_action('login_head', function () {
    printf('<style>.login h1 a{background-image:url("%s")!important;background-size:84px;width:84px;height:84px}</style>', lobera_asset('icon.svg'));
});
add_filter('login_headerurl', fn () => home_url('/'));
add_filter('login_headertext', fn () => get_bloginfo('name'));
