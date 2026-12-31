<?php
defined('ABSPATH') || exit;
$m = fn (string $k) => get_post_meta($args['id'], $k, true);
?>
<ul class="card__chips">
    <li><?php echo lobera_icon('bed') . ' ' . esc_html($m('beds')); ?> Beds</li>
    <li><?php echo lobera_icon('bath') . ' ' . esc_html($m('baths')); ?> Baths</li>
    <li><?php echo lobera_icon('area') . ' ' . esc_html($m('sqft')); ?> sq.ft</li>
</ul>
