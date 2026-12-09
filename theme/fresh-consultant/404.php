<?php
/**
 * Template untuk permintaan yang dikenali WordPress sebagai halaman tidak ditemukan.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="not-found-page">
    <div class="not-found-page__content">
        <p class="not-found-page__code" aria-hidden="true">404</p>
        <h1>Halaman tidak ditemukan</h1>
        <p class="not-found-page__description">Maaf, halaman yang Anda cari tidak tersedia. Periksa kembali alamatnya atau kembali ke beranda.</p>
        <a class="not-found-page__button" href="<?php echo esc_url(home_url('/')); ?>">Kembali ke beranda</a>
    </div>
</main>

<?php get_footer(); ?>
