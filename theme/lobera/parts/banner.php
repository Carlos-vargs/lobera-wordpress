<?php
defined('ABSPATH') || exit;
$a = $args + ['title' => '', 'text' => '', 'image' => 'hero', 'parent' => null];
?>
<section class="banner" style="background-image:linear-gradient(rgb(10 16 34 / .15), rgb(10 16 34 / .65)),url('<?php echo lobera_img($a['image']); ?>')">
    <p class="crumbs">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> /
        <?php if ($a['parent']) : ?><a href="<?php echo esc_url($a['parent'][1]); ?>"><?php echo esc_html($a['parent'][0]); ?></a> /<?php endif; ?>
        <?php echo esc_html($a['title']); ?>
    </p>
    <h1><?php echo esc_html($a['title']); ?></h1>
    <?php if ($a['text']) : ?><p><?php echo esc_html($a['text']); ?></p><?php endif; ?>
</section>
