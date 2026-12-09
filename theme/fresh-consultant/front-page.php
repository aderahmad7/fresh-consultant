<?php
/**
 * Arahkan beranda ke katalog tanpa menggandakan template atau query.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

if (is_preview()) {
    get_template_part('page');
    return;
}

$archive_url = post_type_exists('training') ? get_post_type_archive_link('training') : false;
$home_url = home_url('/');

if (
    $archive_url
    && untrailingslashit($archive_url) !== untrailingslashit($home_url)
    && wp_safe_redirect($archive_url, 302)
) {
    exit;
}

get_header();
?>
<main id="main-content" class="site-main">
    <h1><?php echo esc_html(get_bloginfo('name')); ?></h1>
    <p>Katalog pelatihan belum tersedia saat ini.</p>
</main>
<?php get_footer(); ?>
