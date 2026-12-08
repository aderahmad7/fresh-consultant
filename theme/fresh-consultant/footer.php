<?php
/**
 * The shared site footer.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;
?>

<footer class="site-footer">
    <div class="site-footer__container">
        <div class="site-footer__main<?php echo has_nav_menu('footer') ? '' : ' site-footer__main--no-menu'; ?>">
            <div class="site-footer__identity">
                <a class="site-footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
                    <?php echo esc_html(get_bloginfo('name')); ?>
                </a>
                <p class="site-footer__name"><?php echo esc_html(get_bloginfo('name')); ?></p>
                <p class="site-footer__note">Informasi alamat dan sertifikasi akan ditampilkan setelah diverifikasi.</p>
            </div>

            <?php if (has_nav_menu('footer')) : ?>
                <nav class="site-footer__navigation" aria-label="Navigasi footer">
                    <h2 class="site-footer__heading">Navigasi</h2>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'site-footer__menu',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ]);
                    ?>
                </nav>
            <?php endif; ?>

            <div class="site-footer__help">
                <h2 class="site-footer__heading">Butuh bantuan?</h2>
                <div class="site-footer__help-content">
                    <svg class="site-footer__help-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.7-2.5 2-2.5 4" />
                        <path d="M12 17h.01" />
                    </svg>
                    <p>Informasi kontak akan ditampilkan setelah diverifikasi.</p>
                </div>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
