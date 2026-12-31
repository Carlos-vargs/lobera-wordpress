<?php
defined('ABSPATH') || exit;

require __DIR__ . '/inc/content.php';
require __DIR__ . '/inc/leads.php';
require __DIR__ . '/inc/legal.php';
require __DIR__ . '/inc/seed.php';
require __DIR__ . '/inc/security.php';
require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/brand.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['height' => 48, 'width' => 180, 'flex-width' => true, 'flex-height' => true]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
});

add_action('wp_enqueue_scripts', function () {
    $v = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri();
    wp_enqueue_style('lobera-font', 'https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400..800&display=swap', [], null);
    wp_enqueue_style('lobera', "$uri/assets/css/main.css", [], $v);
    wp_enqueue_script('lobera', "$uri/assets/js/main.js", [], $v, ['strategy' => 'defer', 'in_footer' => true]);
});

/** Ruta de una imagen incluida en el tema. */
function lobera_img(string $name): string {
    if ($custom = get_theme_mod("lobera_img_$name")) {
        return esc_url($custom);
    }
    return esc_url(get_template_directory_uri() . "/assets/img/$name.jpg?v=" . wp_get_theme()->get('Version'));
}

/** Píldora con círculo dorado, el botón de todo el diseño. */
function lobera_button(string $label, string $url, string $tone = 'light'): void {
    printf('<a class="btn btn--%s" href="%s"><span class="btn__label">%s</span><span class="btn__dot">%s</span></a>',
        esc_attr($tone), esc_url($url), esc_html($label), lobera_icon('arrow'));
}

function lobera_icon(string $name): string {
    $stroke = [
        'arrow' => '<path d="M6 18 18 6M8 6h10v10"/>',
        'left'  => '<path d="M20 12H4m7-7-7 7 7 7"/>',
        'right' => '<path d="M4 12h16m-7-7 7 7-7 7"/>',
        'bed'   => '<path d="M3 20v-8h18v8M3 17h18M5 12V5h14v7M7 12V9h4v3m2 0V9h4v3"/>',
        'bath'  => '<path d="M3 12h18v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4zm2 0V5a2 2 0 0 1 4 0M7 19l-1 2m11-2 1 2"/>',
        'area'  => '<rect x="3" y="3" width="18" height="18" rx="5"/><path d="m8 16 8-8m-5 0h5v5m-8-2v5h5"/>',
        'youtube'  => '<rect x="3" y="6" width="18" height="12" rx="4"/><path d="m10.5 9.500 4 2.500-4 2.500z"/>',
        'tiktok'   => '<path d="M14 4v11a4 4 0 1 1-4-4m4-7c.5 2.500 2.500 4.500 5 5"/>',
        'whatsapp' => '<path d="M4 20l1.400-4.200A8 8 0 1 1 8.400 18.700zM9 9c0 3 3 6 6 6l1-1.500-2-1-1 1c-1-.4-2-1.400-2.500-2.500l1-1-1-2z"/>',
        'menu'  => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
    ];
    $fill = [
        'facebook' => '<path d="M12 2a10 10 0 0 0-1.6 19.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.200.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.600V12h2.800l-.4 2.900h-2.400v7A10 10 0 0 0 12 2"/>',
        'x'        => '<path d="M17.8 3h3.100l-6.700 7.700L22 21h-6.200l-4.800-6.300L5.500 21H2.400l7.200-8.200L2 3h6.300l4.400 5.800zm-1.1 16.100h1.700L7.400 4.800H5.600z"/>',
        'linkedin' => '<path d="M5 3H19a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2m.8 7v8.200h2.700V10zM7.100 5.700a1.6 1.6 0 1 0 0 3.200 1.600 1.600 0 0 0 0-3.200M10.4 10v8.200h2.700v-4.300c0-1.100.5-1.700 1.400-1.700s1.200.6 1.200 1.700v4.300h2.700v-5c0-2.200-1.200-3.400-3-3.400a2.6 2.600 0 0 0-2.300 1.200V10z"/>',
    ];
    if (isset($fill[$name])) {
        return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $fill[$name] . '</svg>';
    }
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($stroke[$name] ?? '') . '</svg>';
}

/** Enlaces del menú principal (si no se asigna un menú en wp-admin). */
function lobera_menu_fallback(): void {
    $home = home_url('/');
    echo '<ul>';
    foreach (['' => 'Home', '#property' => 'Property', '#services' => 'Services', '#about' => 'About'] as $hash => $label) {
        printf('<li><a href="%s">%s</a></li>', esc_url($home . $hash), esc_html($label));
    }
    echo '</ul>';
}

add_action('after_setup_theme', fn () => register_nav_menus(['primary' => 'Menú principal', 'footer' => 'Enlaces del pie']));

function lobera_footer_fallback(): void {
    echo '<ul>';
    foreach (['About' => '#about', 'Careers' => '#subscribe', 'Location' => '#faq', 'Services' => '#services', 'Solution' => '#property'] as $label => $hash) {
        printf('<li><a href="%s">%s</a></li>', esc_url(home_url('/' . $hash)), esc_html($label));
    }
    echo '</ul>';
}
