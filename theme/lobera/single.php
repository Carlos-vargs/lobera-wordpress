<?php
/** Detalle de una propiedad, un servicio o una entrada. */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) : the_post();
    $type = get_post_type();
    $id = get_the_ID();
    $parents = ['property' => 'Properties', 'service' => 'Services'];
    $state = sanitize_key($_GET['inquiry'] ?? '');
    ?>
    <main>
    <?php get_template_part('parts/banner', null, [
        'title'  => get_the_title(),
        'image'  => 'hero',
        'parent' => isset($parents[$type]) ? [$parents[$type], get_post_type_archive_link($type)] : null,
    ]); ?>
    <div class="wrap detail">
        <div class="detail__media"><?php the_post_thumbnail('full'); ?></div>
        <div>
            <?php if ($type === 'property') : ?>
                <p class="detail__price">$<?php echo esc_html(number_format((float) get_post_meta($id, 'price', true))); ?></p>
                <?php get_template_part('parts/chips', null, ['id' => $id]); ?>
            <?php endif; ?>
            <div class="detail__text"><?php the_content(); ?></div>
            <?php if (isset($parents[$type])) : ?>
                <div class="inquiry" id="inquiry">
                    <h2><?php echo $type === 'property' ? 'Interested in this property?' : 'Need this service?'; ?></h2>
                    <p>Leave your email and an agent will contact you.</p>
                    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                        <input type="hidden" name="action" value="lobera_subscribe">
                        <input type="hidden" name="about" value="<?php echo (int) $id; ?>">
                        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input type="email" name="email" placeholder="Email" aria-label="Email" required>
                        <button class="btn btn--dark" type="submit"><span class="btn__label">Contact me</span><span class="btn__dot"><?php echo lobera_icon('arrow'); ?></span></button>
                        <?php if ($state) : ?>
                            <p role="status"><?php echo $state === 'ok' ? 'Thanks! We will be in touch.' : 'Check your email and try again.'; ?></p>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($type === 'property') : ?>
        <section class="wrap">
            <h2>More properties</h2>
            <div class="grid"><?php foreach (get_posts(['post_type' => 'property', 'numberposts' => 3, 'exclude' => [$id], 'orderby' => 'menu_order', 'order' => 'ASC']) as $p) { get_template_part('parts/property-card', null, ['post' => $p]); } ?></div>
        </section>
    <?php elseif ($type === 'service') : ?>
        <section class="wrap">
            <h2>Other services</h2>
            <?php get_template_part('parts/service-list', null, ['exclude' => $id]); ?>
        </section>
    <?php endif; ?>
    </main>
<?php endwhile;
get_footer();
