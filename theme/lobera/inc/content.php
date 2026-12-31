<?php
/** Tipos de contenido, campos y textos editables. */
defined('ABSPATH') || exit;

const LOBERA_FIELDS = [
    'property'    => ['price' => 'Precio (USD)', 'beds' => 'Habitaciones', 'baths' => 'Baños', 'sqft' => 'Área (sq.ft)'],
    'testimonial' => ['role' => 'Rol del cliente'],
];

add_action('init', function () {
    $types = [
        'property'    => ['Propiedades', 'Propiedad', true, 'properties', 'dashicons-admin-home'],
        'service'     => ['Servicios', 'Servicio', true, 'services', 'dashicons-clipboard'],
        'testimonial' => ['Testimonios', 'Testimonio', false, false, 'dashicons-format-quote'],
        'faq'         => ['Preguntas', 'Pregunta', false, false, 'dashicons-editor-help'],
    ];
    foreach ($types as $slug => [$plural, $single, $public, $archive, $icon]) {
        register_post_type($slug, [
            'labels'       => ['name' => $plural, 'singular_name' => $single],
            'public'       => $public,
            'show_ui'      => true,
            'has_archive'  => $archive,
            'rewrite'      => $public ? ['slug' => $slug] : false,
            'menu_icon'    => $icon,
            'show_in_rest' => true,
            'supports'     => ['title', 'editor', 'thumbnail', 'page-attributes', 'excerpt'],
        ]);
    }
});

add_action('add_meta_boxes', function (string $type) {
    if (isset(LOBERA_FIELDS[$type])) {
        add_meta_box('lobera', 'Detalles', 'lobera_meta_box', $type, 'normal', 'high');
    }
});

function lobera_meta_box(WP_Post $post): void {
    wp_nonce_field('lobera_meta', 'lobera_meta_nonce');
    foreach (LOBERA_FIELDS[$post->post_type] as $key => $label) {
        printf('<p><label>%s<br><input class="widefat" name="lobera[%s]" value="%s"></label></p>',
            esc_html($label), esc_attr($key), esc_attr(get_post_meta($post->ID, $key, true)));
    }
}

add_action('save_post', function (int $id, WP_Post $post) {
    if (!isset($_POST['lobera_meta_nonce']) || !wp_verify_nonce(sanitize_key($_POST['lobera_meta_nonce']), 'lobera_meta') || !current_user_can('edit_post', $id)) {
        return;
    }
    foreach (array_keys(LOBERA_FIELDS[$post->post_type] ?? []) as $key) {
        update_post_meta($id, $key, sanitize_text_field(wp_unslash($_POST['lobera'][$key] ?? '')));
    }
}, 10, 2);

/** Todas las entradas de un tipo, en el orden definido en wp-admin. */
function lobera_posts(string $type, int $limit = -1): array {
    return get_posts(['post_type' => $type, 'numberposts' => $limit, 'orderby' => 'menu_order', 'order' => 'ASC']);
}

/** Redes disponibles: clave => [nombre, URL inicial]. Una URL vacía oculta la red. */
const LOBERA_NETWORKS = [
    'facebook'  => ['Facebook', 'https://facebook.com/'],
    'instagram' => ['Instagram', 'https://instagram.com/'],
    'x'         => ['Twitter', 'https://x.com/'],
    'linkedin'  => ['Linkedin', 'https://linkedin.com/'],
    'youtube'   => ['YouTube', ''],
    'tiktok'    => ['TikTok', ''],
    'whatsapp'  => ['WhatsApp', ''],
];

/**
 * Todo lo editable en Apariencia → Personalizar → Lobera.
 * sección => [clave => [etiqueta, tipo, valor inicial]]. Tipos: text, textarea, url, image, number, property.
 */
function lobera_schema(): array {
    static $schema;
    if ($schema) {
        return $schema;
    }
    $schema = [
        'Encabezado' => [
            'signup_label' => ['Botón superior: texto (vacío lo oculta)', 'text', 'Sign Up'],
            'signup_url'   => ['Botón superior: enlace', 'url', ''],
        ],
        'Hero' => [
            'img_hero'         => ['Foto de fondo', 'image', ''],
            'hero_title'       => ['Título', 'textarea', "Find Your Dream\nHome With Ease"],
            'hero_text'        => ['Texto', 'textarea', "Browse top listings connect with expert agents and get\nexclusive deals tailored to your lifestyle."],
            'hero_button'      => ['Botón: texto', 'text', 'Lets Explore'],
            'hero_button_url'  => ['Botón: enlace', 'url', ''],
            'card_property'    => ['Tarjeta: usar esta propiedad', 'property', 0],
            'img_card'         => ['Tarjeta manual: foto', 'image', ''],
            'card_title'       => ['Tarjeta manual: título', 'text', 'FULL BUILDING'],
            'card_price'       => ['Tarjeta manual: precio', 'text', '$15.000'],
            'card_term'        => ['Tarjeta: nota junto al precio', 'text', '6 Month'],
            'card_button'      => ['Tarjeta: botón', 'text', 'Details'],
        ],
        'Nosotros' => [
            'img_about'   => ['Foto', 'image', ''],
            'about_title' => ['Título', 'textarea', "Simplifying the Real Estate\nExperience From Start to\nFinish"],
            'stats'       => ['Cifras (una por línea: número|texto)', 'textarea', "100%|Satisfactions Clients\n480+|Property Sells\n150+|Countries & Cities\n170+|Awards Winning"],
        ],
        'Propiedades' => [
            'listings_title'  => ['Título', 'textarea', "Stay Ahead of the Market\nwith Future Listings"],
            'listings_text'   => ['Texto', 'textarea', "See what’s next in the neighborhood homes coming\nsoon tailored to your lifestyle."],
            'listings_button' => ['Botón', 'text', 'View All'],
            'listings_count'  => ['Cuántas mostrar en la portada', 'number', 6],
        ],
        'Servicios' => [
            'services_title'  => ['Título', 'textarea', "Professional Services That\nMove You Forward"],
            'services_text'   => ['Texto', 'textarea', "Whether you're buying selling or investing, our expert\nteam is here to guide you every step of the way"],
            'services_button' => ['Botón', 'text', 'See All'],
        ],
        'Testimonios y preguntas' => [
            'clients_title' => ['Título de testimonios', 'text', 'What Our Clients Say'],
            'img_faq'       => ['Foto junto a las preguntas', 'image', ''],
            'faq_title'     => ['Título de preguntas', 'textarea', "Frequently Asked\nQuestions"],
        ],
        'Banner final' => [
            'img_cta'        => ['Foto de fondo', 'image', ''],
            'cta_title'      => ['Título', 'textarea', "Your Next Property Is\nJust a Click Away"],
            'cta_text'       => ['Texto', 'textarea', "Connect with our expert agents for personalized advice,\nproperty tours, and market insights."],
            'cta_button'     => ['Botón: texto', 'text', 'Get Started'],
            'cta_button_url' => ['Botón: enlace', 'url', ''],
        ],
        'Pie de página' => [
            'footer_title'  => ['Título', 'textarea', "Your Dream Home Awaits\nLet’s Make It Happen"],
            'footer_text'   => ['Texto', 'text', 'Subscribe to get early access to my latest listings.'],
            'budgets'       => ['Opciones de presupuesto (una por línea)', 'textarea', "Under \$100k\n\$100k – \$500k\n\$500k – \$1M\nOver \$1M"],
            'footer_button' => ['Botón del formulario', 'text', 'Submit'],
            'company_title' => ['Título de la columna de enlaces', 'text', 'Company'],
            'social_title'  => ['Título de la columna de redes', 'text', 'Social Media'],
            'img_footer'    => ['Foto', 'image', ''],
            'copyright'     => ['Texto legal (después del año)', 'text', 'All Rights Reserved'],
        ],
    ];
    foreach (LOBERA_NETWORKS as $key => [$name, $url]) {
        $schema['Redes sociales'][$key] = ["$name (URL, vacío la oculta)", 'url', $url];
    }
    return $schema;
}

function lobera_text(string $key): string {
    static $defaults;
    $defaults ??= array_map(fn ($field) => $field[2], array_merge(...array_values(lobera_schema())));
    return (string) get_theme_mod("lobera_$key", $defaults[$key] ?? '');
}

/** Texto multilínea: escapa y respeta los saltos del diseño. */
function lobera_lines(string $key): string {
    return nl2br(esc_html(lobera_text($key)), false);
}

/** Enlace configurable; si está vacío usa el ancla por defecto. */
function lobera_link(string $key, string $fallback): string {
    return lobera_text($key) ?: home_url('/' . $fallback);
}

/** Redes con URL: clave => [nombre, URL]. */
function lobera_socials(): array {
    $out = [];
    foreach (LOBERA_NETWORKS as $key => [$name]) {
        if ($url = lobera_text($key)) {
            $out[$key] = [$name, $url];
        }
    }
    return $out;
}

function lobera_budgets(): array {
    return array_values(array_filter(array_map('sanitize_text_field', explode("\n", lobera_text('budgets')))));
}

add_action('customize_register', function (WP_Customize_Manager $wp) {
    $wp->add_panel('lobera', ['title' => 'Lobera', 'priority' => 20]);
    $choices = [0 => '— Manual —'];
    foreach (lobera_posts('property') as $p) {
        $choices[$p->ID] = $p->post_title;
    }
    $sanitize = ['url' => 'esc_url_raw', 'image' => 'esc_url_raw', 'number' => 'absint', 'property' => 'absint'];
    $n = 0;
    foreach (lobera_schema() as $title => $fields) {
        $section = 'lobera_' . ++$n;
        $wp->add_section($section, ['title' => $title, 'panel' => 'lobera']);
        foreach ($fields as $key => [$label, $type, $default]) {
            $wp->add_setting("lobera_$key", ['default' => $default, 'sanitize_callback' => $sanitize[$type] ?? 'sanitize_textarea_field']);
            $args = ['label' => $label, 'section' => $section];
            if ($type === 'image') {
                $args['description'] = 'Sin imagen se usa la original del tema.';
                $wp->add_control(new WP_Customize_Image_Control($wp, "lobera_$key", $args));
                continue;
            }
            $args['type'] = $type === 'property' ? 'select' : $type;
            if ($type === 'property') {
                $args['choices'] = $choices;
            }
            $wp->add_control("lobera_$key", $args);
        }
    }
});

// Precio y medidas visibles en el listado de propiedades del panel.
add_filter('manage_property_posts_columns', fn (array $c) => array_slice($c, 0, 2, true) + LOBERA_FIELDS['property'] + $c);
add_action('manage_property_posts_custom_column', function (string $column, int $id) {
    if (isset(LOBERA_FIELDS['property'][$column])) {
        echo esc_html(get_post_meta($id, $column, true));
    }
}, 10, 2);
