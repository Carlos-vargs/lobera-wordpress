<?php
/** Suscripciones del formulario del pie. Se guardan como entradas privadas. */
defined('ABSPATH') || exit;

add_action('init', function () {
    register_post_type('lead', [
        'labels'       => ['name' => 'Suscriptores', 'singular_name' => 'Suscriptor'],
        'public'       => false,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-email',
        'supports'     => ['title', 'editor'],
        'capabilities' => array_fill_keys(['edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'delete_posts', 'publish_posts', 'read_private_posts'], 'manage_options') + ['create_posts' => 'do_not_allow'],
    ]);
});

/*
 * Sin nonce a propósito: es un formulario anónimo y los nonces caducan en páginas cacheadas.
 * Contra el spam: campo trampa, límite por IP y sin correos duplicados.
 */
function lobera_subscribe(): void {
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $budget = sanitize_text_field(wp_unslash($_POST['budget'] ?? ''));
    // Consulta desde el detalle de una propiedad o servicio: el título se toma del servidor.
    $about = get_post((int) ($_POST['about'] ?? 0));
    if (!$about || $about->post_status !== 'publish' || !in_array($about->post_type, ['property', 'service'], true)) {
        $about = null;
    }
    $done = function (string $state) use ($about): void {
        $url = $about
            ? add_query_arg('inquiry', $state, get_permalink($about)) . '#inquiry'
            : add_query_arg('subscribed', $state, home_url('/')) . '#subscribe';
        wp_safe_redirect($url);
        exit;
    };

    if (!empty($_POST['website'])) {
        $done('ok');
    }
    if (!is_email($email) || ($budget !== '' && !in_array($budget, lobera_budgets(), true))) {
        $done('error');
    }
    $key = 'lobera_rl_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
    $hits = (int) get_transient($key);
    if ($hits >= 5) {
        $done('error');
    }
    set_transient($key, $hits + 1, 10 * MINUTE_IN_SECONDS);

    $note = $about ? 'Interested in: ' . $about->post_title : $budget;
    $found = get_posts(['post_type' => 'lead', 'title' => $email, 'post_status' => 'private', 'numberposts' => 1]);
    if (!$found) {
        wp_insert_post(['post_type' => 'lead', 'post_status' => 'private', 'post_title' => $email, 'post_content' => $note]);
    } elseif ($note !== '' && !str_contains($found[0]->post_content, $note)) {
        wp_update_post(['ID' => $found[0]->ID, 'post_content' => trim($found[0]->post_content . "\n" . $note)]);
    }
    $done('ok');
}
add_action('admin_post_nopriv_lobera_subscribe', 'lobera_subscribe');
add_action('admin_post_lobera_subscribe', 'lobera_subscribe');
