<?php
defined('ABSPATH') || exit;
get_header();
$home = home_url('/');
?>
<main>
<section class="hero" style="background-image:url('<?php echo lobera_img('hero'); ?>')">
    <div class="hero__copy">
        <h1><?php echo lobera_lines('hero_title'); ?></h1>
        <p><?php echo lobera_lines('hero_text'); ?></p>
        <?php lobera_button(lobera_text('hero_button'), lobera_link('hero_button_url', '#property')); ?>
    </div>
    <ul class="hero__social">
        <?php foreach (lobera_socials() as $key => [$name, $url]) : ?>
            <li><a class="glass-hover" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($name); ?>" rel="noopener" target="_blank"><?php echo lobera_icon($key); ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php
    $featured = get_post((int) lobera_text('card_property'));
    $featured = $featured && $featured->post_type === 'property' && $featured->post_status === 'publish' ? $featured : null;
    $card = $featured
        ? [get_the_post_thumbnail_url($featured, 'full') ?: lobera_img('card'), get_the_title($featured), '$' . number_format((float) get_post_meta($featured->ID, 'price', true)), get_permalink($featured)]
        : [lobera_img('card'), lobera_text('card_title'), lobera_text('card_price'), $home . '#property'];
    ?>
    <aside class="hero__card">
        <img src="<?php echo esc_url($card[0]); ?>" alt="">
        <div>
            <h2><?php echo esc_html($card[1]); ?></h2>
            <p><strong><?php echo esc_html($card[2]); ?></strong> <?php echo esc_html(lobera_text('card_term')); ?></p>
            <a href="<?php echo esc_url($card[3]); ?>"><?php echo esc_html(lobera_text('card_button')); ?> <?php echo lobera_icon('arrow'); ?></a>
        </div>
    </aside>
</section>

<section class="about" id="about">
    <img class="about__img" src="<?php echo lobera_img('about'); ?>" alt="Modern villa with pool">
    <div>
        <h2><?php echo lobera_lines('about_title'); ?></h2>
        <dl class="stats">
            <?php foreach (array_filter(explode("\n", lobera_text('stats'))) as $row) :
                [$num, $label] = array_pad(explode('|', trim($row), 2), 2, ''); ?>
                <div><dt><?php echo esc_html($num); ?></dt><dd><?php echo esc_html($label); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<section class="listings" id="property">
    <div class="head">
        <h2><?php echo lobera_lines('listings_title'); ?></h2>
        <div class="head__aside">
            <p><?php echo lobera_lines('listings_text'); ?></p>
            <?php lobera_button(lobera_text('listings_button'), get_post_type_archive_link('property'), 'dark'); ?>
        </div>
    </div>
    <div class="grid">
        <?php foreach (lobera_posts('property', max(1, (int) lobera_text('listings_count'))) as $p) { get_template_part('parts/property-card', null, ['post' => $p]); } ?>
    </div>
</section>

<section class="services" id="services">
    <div class="head">
        <h2><?php echo lobera_lines('services_title'); ?></h2>
        <div class="head__aside">
            <p><?php echo lobera_lines('services_text'); ?></p>
            <?php lobera_button(lobera_text('services_button'), get_post_type_archive_link('service'), 'dark'); ?>
        </div>
    </div>
    <?php get_template_part('parts/service-list'); ?>
</section>

<section class="clients">
    <h2><?php echo esc_html(lobera_text('clients_title')); ?></h2>
    <div class="slider">
        <?php foreach (lobera_posts('testimonial') as $t) : ?>
            <figure class="quote">
                <blockquote><?php echo esc_html(wp_strip_all_tags($t->post_content)); ?></blockquote>
                <figcaption>
                    <?php if (has_post_thumbnail($t)) : echo get_the_post_thumbnail($t, 'full', ['loading' => 'lazy']); else : ?>
                        <span class="quote__initial" aria-hidden="true"><?php echo esc_html(mb_substr(get_the_title($t), 0, 1)); ?></span>
                    <?php endif; ?>
                    <span><b><?php echo esc_html(get_the_title($t)); ?></b><small><?php echo esc_html(get_post_meta($t->ID, 'role', true)); ?></small></span>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <div class="slider__nav">
        <button type="button" data-dir="-1" aria-label="Previous testimonial" disabled><?php echo lobera_icon('left'); ?></button>
        <button type="button" data-dir="1" aria-label="Next testimonial"><?php echo lobera_icon('right'); ?></button>
    </div>
</section>

<section class="faq" id="faq">
    <img class="faq__img" src="<?php echo lobera_img('faq'); ?>" alt="Three-storey house at dusk" loading="lazy">
    <div>
        <h2><?php echo lobera_lines('faq_title'); ?></h2>
        <?php foreach (lobera_posts('faq') as $i => $f) : ?>
            <details name="faq"<?php echo $i === 0 ? ' open' : ''; ?>>
                <summary><?php echo esc_html(get_the_title($f)); ?></summary>
                <p><?php echo esc_html(wp_strip_all_tags($f->post_content)); ?></p>
            </details>
        <?php endforeach; ?>
    </div>
</section>

<section class="cta" style="background-image:url('<?php echo lobera_img('cta'); ?>')">
    <h2><?php echo lobera_lines('cta_title'); ?></h2>
    <p><?php echo lobera_lines('cta_text'); ?></p>
    <?php lobera_button(lobera_text('cta_button'), lobera_text('cta_button_url') ?: '#subscribe'); ?>
</section>
</main>
<?php get_footer();
