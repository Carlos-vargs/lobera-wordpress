<?php defined('ABSPATH') || exit;
$state = sanitize_key($_GET['subscribed'] ?? '');
?>
<footer class="footer" id="subscribe">
    <div class="footer__lead">
        <h2><?php echo lobera_lines('footer_title'); ?></h2>
        <p><?php echo esc_html(lobera_text('footer_text')); ?></p>
        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
            <input type="hidden" name="action" value="lobera_subscribe">
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <input type="email" name="email" placeholder="Email" aria-label="Email" required>
            <select name="budget" aria-label="Budget">
                <option value="">Budget</option>
                <?php foreach (lobera_budgets() as $b) : ?><option><?php echo esc_html($b); ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn--light" type="submit"><span class="btn__label"><?php echo esc_html(lobera_text('footer_button')); ?></span><span class="btn__dot"><?php echo lobera_icon('arrow'); ?></span></button>
            <?php if ($state) : ?>
                <p class="footer__msg" role="status"><?php echo $state === 'ok' ? 'Thanks! You are on the list.' : 'Check your email and try again.'; ?></p>
            <?php endif; ?>
        </form>
    </div>
    <div class="footer__col">
        <h3><?php echo esc_html(lobera_text('company_title')); ?></h3>
        <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'depth' => 1, 'fallback_cb' => 'lobera_footer_fallback']); ?>
    </div>
    <div class="footer__col">
        <h3><?php echo esc_html(lobera_text('social_title')); ?></h3>
        <ul>
            <?php foreach (lobera_socials() as [$name, $url]) : ?>
                <li><a href="<?php echo esc_url($url); ?>" rel="noopener" target="_blank"><?php echo esc_html($name); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <img class="footer__img" src="<?php echo lobera_img('footer'); ?>" alt="Aerial view of a neighborhood" loading="lazy">
    <div class="footer__bottom">
        <span>©<?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(lobera_text('copyright')); ?></span>
        <a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>">Terms of Service</a>
        <a href="<?php echo esc_url(home_url('/privacy/')); ?>">Privacy policy</a>
    </div>
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
