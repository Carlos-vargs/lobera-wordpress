<?php
/** Endurecimiento básico de WordPress, sin plugins. */
defined('ABSPATH') || exit;

// Sin editor de archivos en el panel.
if (!defined('DISALLOW_FILE_EDIT')) {
    define('DISALLOW_FILE_EDIT', true);
}

// No anunciar versión ni puntos de entrada.
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
add_filter('the_generator', '__return_empty_string');

// XML-RPC y pingbacks fuera.
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', '__return_empty_array');
add_filter('wp_headers', function (array $h): array {
    unset($h['X-Pingback']);
    return $h;
});
add_filter('wp_is_application_passwords_available', '__return_false');

// El sitio no usa comentarios.
add_filter('comments_open', '__return_false');
add_filter('pings_open', '__return_false');

// Sin enumeración de usuarios.
add_filter('rest_endpoints', function (array $endpoints): array {
    if (!current_user_can('list_users')) {
        unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\\d]+)']);
    }
    return $endpoints;
});
add_action('template_redirect', function () {
    if (is_author() || (isset($_GET['author']) && !is_user_logged_in())) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
}, 1);
add_filter('wp_sitemaps_add_provider', fn ($provider, string $name) => $name === 'users' ? false : $provider, 10, 2);

// Login: mensaje genérico y máximo 5 intentos fallidos por IP cada 15 minutos.
add_filter('login_errors', fn () => 'Invalid login details.');

function lobera_login_key(): string {
    return 'lobera_login_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
}
add_action('wp_login_failed', function () {
    set_transient(lobera_login_key(), (int) get_transient(lobera_login_key()) + 1, 15 * MINUTE_IN_SECONDS);
});
add_filter('authenticate', function ($user, $username) {
    return $username && (int) get_transient(lobera_login_key()) >= 5
        ? new WP_Error('lobera_locked', 'Too many attempts. Try again later.')
        : $user;
}, 30, 2);

// Cabeceras de seguridad.
add_action('send_headers', function () {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    if (is_ssl()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
    header_remove('X-Powered-By');
});
