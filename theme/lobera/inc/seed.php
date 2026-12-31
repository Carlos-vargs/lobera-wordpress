<?php
/** Contenido inicial al activar el tema. Solo corre una vez. */
defined('ABSPATH') || exit;

function lobera_attach(int $post_id, string $name): void {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam("$name.jpg");
    copy(get_template_directory() . "/assets/img/$name.jpg", $tmp);
    $id = media_handle_sideload(['name' => "$name.jpg", 'tmp_name' => $tmp], $post_id);
    if (!is_wp_error($id)) {
        set_post_thumbnail($post_id, $id);
    }
}

function lobera_create(string $type, array $post, array $meta = [], string $image = ''): void {
    $id = wp_insert_post($post + ['post_type' => $type, 'post_status' => 'publish', 'meta_input' => $meta]);
    if ($id && $image) {
        lobera_attach($id, $image);
    }
}

add_action('after_switch_theme', function () {
    if (get_option('lobera_seeded')) {
        return;
    }
    update_option('lobera_seeded', 1);
    set_time_limit(120);
    add_filter('intermediate_image_sizes_advanced', '__return_empty_array'); // las fotos ya vienen a su tamaño

    $props = [['Oakwood Heights', 800000], ['Boston Retreat', 35800], ['Havasu Bave', 39600], ['Oceanveil Estate', 38000], ['Azurewave Villa', 480320], ['Seabreeze Vila', 150000]];
    foreach ($props as $i => [$title, $price]) {
        lobera_create('property', [
            'post_title' => $title, 'menu_order' => $i,
            'post_content' => "$title is a light-filled home with open living spaces, a private garden and easy access to the neighborhood. Contact our agents to schedule a tour.",
        ], ['price' => $price, 'beds' => 6, 'baths' => 5, 'sqft' => 2400], 'property-' . ($i + 1));
    }

    $services = [
        'Property Buying Assistance' => 'Finding the right property can be overwhelming but it doesn’t have to be. Our experienced agents are here to guide you through every step of the buying process from understanding your needs and preferences to negotiating the best deal. We offer expert insights on local market trends, schedule personalized viewings, and handle all the',
        'Home Selling Services'      => 'We price your home with real market data, prepare it for photos and viewings, and manage every offer until closing day.',
        'Rental & Leasing Support'   => 'From tenant screening to lease paperwork, we help owners and renters agree on fair terms with no surprises.',
        'Real Estate Investment'     => 'We analyze yield, location and risk so you can grow a property portfolio with confidence.',
    ];
    $i = 0;
    foreach ($services as $title => $text) {
        lobera_create('service', ['post_title' => $title, 'post_content' => $text, 'menu_order' => $i, 'post_date' => '2025-09-25 12:00:00'], [], 'service-' . ++$i);
    }

    $quotes = [
        ['James R.', 'Property Investor', '“As an investor, I’ve worked with many agents, but this team stands out. They know the market and always go the extra mile.”'],
        ['Sarah M', 'First-Time Buyer', '“Professional responsive and truly cared about our needs. They found us the perfect home in no time. Highly recommended!”'],
        ['Linda & Mark T', 'Home Sellers', '“Selling our home felt effortless. From staging to closing, everything was handled smoothly and professionally.”'],
    ];
    foreach ($quotes as $i => [$name, $role, $text]) {
        lobera_create('testimonial', ['post_title' => $name, 'post_content' => $text, 'menu_order' => $i], ['role' => $role], 'avatar-' . ($i + 1));
    }

    $faqs = [
        'What’s my home worth?'             => 'We offer a free property valuation based on current market data and local trends. Contact us for a personalized estimate.',
        'Are virtual tours available?'      => 'Yes. Most listings include a virtual tour, and we can arrange a live video walkthrough on request.',
        'What is a buyer’s agent?'          => 'A buyer’s agent represents you: they find properties, negotiate the price and guide you to closing.',
        'What areas do you serve?'          => 'We serve the city and surrounding neighborhoods. Ask us about a specific area.',
        'How quickly can I sell my home?'   => 'It depends on price, condition and demand. Well-priced homes usually receive offers within weeks.',
    ];
    $i = 0;
    foreach ($faqs as $q => $a) {
        lobera_create('faq', ['post_title' => $q, 'post_content' => $a, 'menu_order' => $i++]);
    }

    lobera_create('page', ['post_title' => 'Terms of Service', 'post_name' => 'terms-of-service', 'post_content' => lobera_legal('terms-of-service')]);
    lobera_create('page', ['post_title' => 'Privacy policy', 'post_name' => 'privacy', 'post_content' => lobera_legal('privacy')]);

    remove_filter('intermediate_image_sizes_advanced', '__return_empty_array');
    if (!get_option('permalink_structure')) {
        update_option('permalink_structure', '/%postname%/');
    }
    flush_rewrite_rules();
});

/** Sustituye las páginas legales provisionales, sin pisar texto que alguien haya editado. */
function lobera_upgrade_legal(): void {
    foreach (['terms-of-service' => 'Demo site. Listings', 'privacy' => 'Demo site. The email'] as $slug => $start) {
        $page = get_page_by_path($slug);
        if ($page && str_starts_with(trim($page->post_content), $start)) {
            wp_update_post(['ID' => $page->ID, 'post_content' => lobera_legal($slug),
                'post_title' => $slug === 'privacy' ? 'Privacy Policy' : 'Terms of Service']);
        }
    }
}

/** Contenido añadido en versiones posteriores; corre una sola vez al entrar al panel. */
function lobera_upgrade(): void {
    $version = (int) get_option('lobera_data_version', 1);
    if (!get_option('lobera_seeded') || $version >= 3) {
        return;
    }
    update_option('lobera_data_version', 3);
    lobera_upgrade_legal();
    if ($version >= 2) {
        return;
    }
    $quotes = [
        ['Daniel K.', 'Homeowner', '“They explained every step in plain language. We never felt rushed, and the house we chose still feels right.”'],
        ['Priya S.', 'Relocating Buyer', '“I moved from another city and they arranged video tours for me. I signed with total confidence.”'],
        ['Marcus L.', 'Landlord', '“Finding reliable tenants used to take months. Their rental team had my apartment leased in two weeks.”'],
        ['Elena & Tom R.', 'Family Buyers', '“They listened to what our family needed and only showed us homes that matched. It saved us so much time.”'],
    ];
    foreach ($quotes as $i => [$name, $role, $text]) {
        lobera_create('testimonial', ['post_title' => $name, 'post_content' => $text, 'menu_order' => 3 + $i], ['role' => $role]);
    }
}
add_action('admin_init', 'lobera_upgrade');
add_action('after_switch_theme', 'lobera_upgrade', 20);
