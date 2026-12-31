<?php
/** Listados, páginas y 404. */
defined('ABSPATH') || exit;
get_header();
?>
<main>
<?php if (is_post_type_archive('property')) :
    get_template_part('parts/banner', null, ['title' => 'All Properties', 'text' => str_replace("\n", ' ', lobera_text('listings_text'))]); ?>
    <div class="wrap"><div class="grid"><?php foreach (lobera_posts('property') as $p) { get_template_part('parts/property-card', null, ['post' => $p]); } ?></div></div>
<?php elseif (is_post_type_archive('service')) :
    get_template_part('parts/banner', null, ['title' => 'Our Services', 'text' => str_replace("\n", ' ', lobera_text('services_text'))]); ?>
    <div class="wrap"><?php get_template_part('parts/service-list'); ?></div>
<?php elseif (have_posts()) : while (have_posts()) : the_post();
    get_template_part('parts/banner', null, ['title' => get_the_title()]); ?>
    <div class="wrap"><article class="entry"><?php the_content(); ?></article></div>
<?php endwhile; else :
    get_template_part('parts/banner', null, ['title' => 'Page not found']); ?>
    <div class="wrap"><?php lobera_button('Back home', home_url('/'), 'dark'); ?></div>
<?php endif; ?>
</main>
<?php get_footer();
