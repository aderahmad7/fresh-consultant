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
                    <?php $footer_logo = '/assets/images/fresh-consultant-logo-white.webp'; ?>
                    <?php if (is_file(get_theme_file_path($footer_logo))) : ?>
                        <img src="<?php echo esc_url(get_theme_file_uri($footer_logo)); ?>" width="910" height="490" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy">
                    <?php else : ?>
                        <?php echo esc_html(get_bloginfo('name')); ?>
                    <?php endif; ?>
                </a>
                <p class="site-footer__name">PT FRESH GALANG MANDIRI</p>
                <p class="site-footer__note">No. 41/B1, Perum Nitikan Jaya Residence, Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p>
                <?php
                $reference_marks = [
                    ['file' => '/assets/images/Crisp ALPK3 Indonesia Gear Logo.webp', 'alt' => 'Logo ALPK3 yang terlihat pada desain referensi'],
                    ['file' => '/assets/images/ISO 9001_2015 Globe Emblem.webp', 'alt' => 'Logo ISO 9001:2015 yang terlihat pada desain referensi'],
                ];
                ?>
                <div class="site-footer__reference-marks" aria-label="Logo contoh dari desain referensi; status afiliasi belum diverifikasi">
                    <?php foreach ($reference_marks as $mark) : ?>
                        <?php if (is_file(get_theme_file_path($mark['file']))) : ?>
                            <img src="<?php echo esc_url(get_theme_file_uri($mark['file'])); ?>" alt="<?php echo esc_attr($mark['alt']); ?>" width="96" height="96" loading="lazy">
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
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
                    <p>Contoh dari desain: (0274) 422-1986<br>fresh_consultant@yahoo.com</p>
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