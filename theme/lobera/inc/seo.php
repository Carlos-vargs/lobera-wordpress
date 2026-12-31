<?php
/** Metadatos, Open Graph y datos estructurados. El sitemap es el de WordPress (/wp-sitemap.xml). */
defined('ABSPATH') || exit;

function lobera_description(): string {
    if (is_front_page()) {
        $text = lobera_text('hero_text');
    } elseif (is_singular()) {
        $text = get_post_field('post_content', get_queried_object_id());
    } elseif (is_post_type_archive('property')) {
        $text = lobera_text('listings_text');
    } elseif (is_post_type_archive('service')) {
        $text = lobera_text('services_text');
    } else {
        $text = get_bloginfo('description');
    }
    return wp_html_excerpt(trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($text))), 155, '…');
}

function lobera_url(): string {
    if (is_singular()) {
        return (string) get_permalink(get_queried_object_id());
    }
    if (is_post_type_archive()) {
        return (string) get_post_type_archive_link(get_query_var('post_type'));
    }
    return home_url('/');
}

add_action('wp_head', function () {
    if (is_404()) {
        return;
    }
    $title = wp_get_document_title();
    $desc = lobera_description();
    $url = lobera_url();
    $own = is_singular() && !is_front_page() ? get_the_post_thumbnail_url(get_queried_object_id(), 'full') : '';
    $image = $own ?: lobera_asset('og.jpg');

    printf('<meta name="description" content="%s">' . "\n", esc_attr($desc));
    if (!is_singular() || is_front_page()) { // WordPress ya pone el canonical en las vistas de detalle
        printf('<link rel="canonical" href="%s">' . "\n", esc_url($url));
    }
    $og = ['og:type' => is_singular() && !is_front_page() ? 'article' : 'website', 'og:site_name' => get_bloginfo('name'),
        'og:title' => $title, 'og:description' => $desc, 'og:url' => $url, 'og:image' => $image, 'og:locale' => get_locale()];
    foreach ($og as $key => $value) {
        printf('<meta property="%s" content="%s">' . "\n", esc_attr($key), esc_attr($value));
    }
    printf('<meta property="og:image:alt" content="%s">' . "\n", esc_attr($title));
    if (!$own) {
        echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    printf('<meta name="twitter:title" content="%s">' . "\n", esc_attr($title));
    printf('<meta name="twitter:description" content="%s">' . "\n", esc_attr($desc));
    printf('<meta name="twitter:image" content="%s">' . "\n", esc_url($image));

    $graph = [['@type' => 'RealEstateAgent', '@id' => home_url('/#agent'), 'name' => get_bloginfo('name'), 'url' => home_url('/'),
        'image' => get_template_directory_uri() . '/assets/img/hero.jpg']];
    if (is_front_page()) {
        $graph[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f->post_title,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($f->post_content)]], lobera_posts('faq'))];
    } elseif (is_singular('property')) {
        $graph[] = ['@type' => 'RealEstateListing', 'name' => get_the_title(get_queried_object_id()), 'url' => $url, 'image' => $image,
            'description' => $desc, 'offers' => ['@type' => 'Offer', 'priceCurrency' => 'USD',
                'price' => (float) get_post_meta(get_queried_object_id(), 'price', true), 'seller' => ['@id' => home_url('/#agent')]]];
    }
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_HEX_TAG) . "</script>\n";
}, 5);

// Imagen principal de la portada antes que el resto, y conexión anticipada a las fuentes.
add_action('wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    if (is_front_page()) {
        printf('<link rel="preload" as="image" href="%s">' . "\n", lobera_img('hero'));
    }
}, 1);

// Texto alternativo para las fotos sin uno propio.
add_filter('wp_get_attachment_image_attributes', function (array $attr, WP_Post $att): array {
    if (empty($attr['alt']) && $att->post_parent) {
        $attr['alt'] = get_the_title($att->post_parent);
    }
    return $attr;
}, 10, 2);

// Títulos en el idioma del sitio: la portada lleva el lema del hero y los listados no usan el nombre interno.
add_filter('document_title_parts', function (array $parts): array {
    if (is_front_page()) {
        $parts['tagline'] = trim(preg_replace('/\s+/', ' ', lobera_text('hero_title')));
    } elseif (is_post_type_archive('property')) {
        $parts['title'] = 'Properties';
    } elseif (is_post_type_archive('service')) {
        $parts['title'] = 'Services';
    }
    return $parts;
});
add_filter('document_title_separator', fn () => '|');
