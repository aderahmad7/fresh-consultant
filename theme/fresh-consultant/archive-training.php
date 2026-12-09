<?php

/**
 * Template arsip katalog pelatihan.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

$filter_taxonomies = [
    'category'      => ['taxonomy' => 'training_category', 'label' => 'Kategori'],
    'method'        => ['taxonomy' => 'training_method', 'label' => 'Metode'],
    'certification' => ['taxonomy' => 'training_certification', 'label' => 'Sertifikasi'],
    'location'      => ['taxonomy' => 'training_location', 'label' => 'Lokasi'],
];

$sections = [
    'sertifikasi'    => ['title' => 'Pelatihan Sertifikasi', 'class' => 'training-catalog__section--certified'],
    'nonsertifikasi' => ['title' => 'Pelatihan Nonsertifikasi', 'class' => 'training-catalog__section--noncertified'],
];

$archive_url = get_post_type_archive_link('training');
$catalog_ready = $archive_url
    && function_exists('fc_get_catalog_state')
    && function_exists('fc_get_catalog_query_args')
    && function_exists('fc_get_catalog_page_url');
$catalog_state = $catalog_ready ? fc_get_catalog_state($_GET) : [];

// Form GET mengganti query string pada URL tujuan di browser.
$route_query = $archive_url ? wp_parse_url($archive_url, PHP_URL_QUERY) : '';
$route_params = [];
if ($route_query) {
    wp_parse_str($route_query, $route_params);
}

$request_page = get_page_by_path('registration', OBJECT, 'page');
$request_url = $request_page && $request_page->post_status === 'publish' && is_post_publicly_viewable($request_page) && empty($request_page->post_password)
    ? get_permalink($request_page->ID)
    : false;

$hero_image = '/assets/images/Modern Construction Team at Work.webp';
$hero_style = is_file(get_theme_file_path($hero_image))
    ? "--fc-catalog-hero-image: url('" . esc_url(get_theme_file_uri($hero_image)) . "');"
    : '';

get_header();
?>

<main id="main-content" class="training-catalog">
    <section id="catalog-top" class="training-catalog__hero" aria-labelledby="catalog-title"<?php if ($hero_style) : ?> style="<?php echo esc_attr($hero_style); ?>"<?php endif; ?>>
        <div class="fc-container training-catalog__hero-inner">
            <p class="training-catalog__eyebrow">Program Pelatihan</p>
            <h1 id="catalog-title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
            <p class="training-catalog__hero-description">Jelajahi program pelatihan yang tersedia dan temukan topik yang sesuai dengan kebutuhan Anda.</p>
            <?php if ($request_url) : ?>
                <a class="fc-button training-catalog__request-cta" href="<?php echo esc_url($request_url); ?>">Ajukan Pelatihan</a>
            <?php endif; ?>
        </div>
    </section>

    <section id="daftar-pelatihan" class="training-catalog__discovery" aria-labelledby="catalog-discovery-title">
        <div class="fc-container">
            <h2 id="catalog-discovery-title" class="training-catalog__visually-hidden">Temukan pelatihan</h2>
            <?php if ($catalog_ready) : ?>
                <form class="training-catalog__controls" method="get" action="<?php echo esc_url($archive_url); ?>">
                    <?php if (isset($route_params['post_type']) && $route_params['post_type'] === 'training') : ?>
                        <input type="hidden" name="post_type" value="training">
                    <?php endif; ?>
                    <div class="training-catalog__search">
                        <label for="catalog-search" class="training-catalog__visually-hidden">Cari pelatihan atau kompetensi</label>
                        <input id="catalog-search" name="q" type="search" value="<?php echo esc_attr($catalog_state['q']); ?>" placeholder="Cari pelatihan atau kompetensi...">
                        <button type="submit" class="fc-button">Cari Pelatihan</button>
                    </div>
                    <div class="training-catalog__filters">
                        <?php foreach ($filter_taxonomies as $key => $filter) : ?>
                            <?php
                            $terms = taxonomy_exists($filter['taxonomy'])
                                ? get_terms(['taxonomy' => $filter['taxonomy'], 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC'])
                                : [];
                            $terms = is_wp_error($terms) ? [] : $terms;
                            ?>
                            <div class="training-catalog__filter">
                                <label for="catalog-<?php echo esc_attr($key); ?>"><?php echo esc_html($filter['label']); ?></label>
                                <select id="catalog-<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" class="<?php echo $catalog_state[$key] !== '' ? 'is-active' : ''; ?>">
                                    <option value=""><?php echo esc_html('Semua ' . $filter['label']); ?></option>
                                    <?php foreach ($terms as $term) : ?>
                                        <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($catalog_state[$key], $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endforeach; ?>
                        <div class="training-catalog__filter">
                            <label for="catalog-sort">Urutkan</label>
                            <select id="catalog-sort" name="sort" class="<?php echo $catalog_state['sort'] !== 'newest' ? 'is-active' : ''; ?>">
                                <option value="newest" <?php selected($catalog_state['sort'], 'newest'); ?>>Terbaru</option>
                                <option value="title_asc" <?php selected($catalog_state['sort'], 'title_asc'); ?>>Judul A–Z</option>
                                <option value="start_date_asc" <?php selected($catalog_state['sort'], 'start_date_asc'); ?>>Tanggal mulai paling awal</option>
                            </select>
                        </div>
                    </div>
                    <a class="training-catalog__reset" href="<?php echo esc_url($archive_url); ?>">Reset filter</a>
                </form>
            <?php else : ?>
                <p class="training-catalog__empty">Katalog pelatihan belum tersedia. Hubungi pengelola situs.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($catalog_ready) : foreach ($sections as $slug => $section) : ?>
            <?php
            $trainings = new WP_Query(fc_get_catalog_query_args($catalog_state, $slug));
            $page_key = $slug === 'sertifikasi' ? 'certified_page' : 'noncertified_page';
            $current_page = $catalog_state[$page_key];
            $total_pages = (int) $trainings->max_num_pages;
            $total_results = (int) $trainings->found_posts;
            $visible_count = (int) $trainings->post_count;
            $per_page = max(1, (int) $trainings->get('posts_per_page'));
            $first_result = ($current_page - 1) * $per_page + 1;
            $last_result = $first_result + $visible_count - 1;
            $is_conflict = $catalog_state['certification'] !== '' && $catalog_state['certification'] !== $slug;
            ?>
            <section class="training-catalog__section <?php echo esc_attr($section['class']); ?>" aria-labelledby="catalog-<?php echo esc_attr($slug); ?>-title">
                <div class="fc-container">
                    <h2 id="catalog-<?php echo esc_attr($slug); ?>-title" class="training-catalog__section-title"><?php echo esc_html($section['title']); ?></h2>
                    <?php if ($visible_count) : ?>
                        <p class="training-catalog__results"><?php echo esc_html(sprintf('Menampilkan %1$d pelatihan (%2$d–%3$d dari %4$d), halaman %5$d dari %6$d.', $visible_count, $first_result, $last_result, $total_results, $current_page, $total_pages)); ?></p>
                    <?php elseif ($current_page > 1) : ?>
                        <p class="training-catalog__results">
                            <?php echo esc_html(sprintf(
                                'Tidak ada pelatihan yang ditampilkan pada halaman %d.',
                                $current_page
                            )); ?>
                        </p>
                    <?php else : ?>
                        <p class="training-catalog__results">Menampilkan 0 pelatihan dari 0 hasil.</p>
                    <?php endif; ?>
                    <?php if ($trainings->have_posts()) : ?>
                        <div class="training-catalog__grid">
                            <?php while ($trainings->have_posts()) : $trainings->the_post(); ?>
                                <?php get_template_part('template-parts/training-card'); ?>
                            <?php endwhile; ?>
                        </div>
                    <?php else : ?>
                        <div class="training-catalog__empty">
                            <?php if ($current_page > 1) : ?>
                                <p>Halaman hasil ini tidak tersedia.</p>
                                <?php $first_page_url = fc_get_catalog_page_url($catalog_state, $slug, 1); ?>
                                <?php if ($first_page_url) : ?><a href="<?php echo esc_url($first_page_url); ?>">Kembali ke halaman pertama <?php echo esc_html($section['title']); ?></a><?php endif; ?>
                            <?php elseif ($is_conflict) : ?>
                                <p>Filter sertifikasi yang dipilih tidak mencakup bagian ini.</p>
                            <?php elseif ($catalog_state['q'] !== '' || $catalog_state['category'] !== '' || $catalog_state['method'] !== '' || $catalog_state['location'] !== '') : ?>
                                <p>Tidak ada pelatihan yang sesuai dengan pencarian atau filter ini.</p>
                            <?php else : ?>
                                <p>Belum ada pelatihan dalam bagian ini.</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($visible_count && $total_pages > 1) : ?>
                        <nav class="training-catalog__pagination" aria-label="Halaman <?php echo esc_attr($section['title']); ?>">
                            <?php if ($current_page > 1) : ?>
                                <?php $previous_url = fc_get_catalog_page_url($catalog_state, $slug, $current_page - 1); ?>
                                <?php if ($previous_url) : ?><a href="<?php echo esc_url($previous_url); ?>" aria-label="Halaman sebelumnya: <?php echo esc_attr($section['title']); ?>">&lsaquo;</a><?php endif; ?>
                            <?php endif; ?>
                            <?php
                            $first_link = max(1, min($current_page - 2, $total_pages - 4));
                            $last_link = min($total_pages, $first_link + 4);
                            for ($page = $first_link; $page <= $last_link; $page++) :
                                $page_url = fc_get_catalog_page_url($catalog_state, $slug, $page);
                                if (!$page_url) {
                                    continue;
                                }
                            ?>
                                <a href="<?php echo esc_url($page_url); ?>" aria-label="<?php echo esc_attr(sprintf('%s, halaman %d', $section['title'], $page)); ?>" <?php if ($page === $current_page) : ?>aria-current="page" <?php endif; ?>><?php echo esc_html((string) $page); ?></a>
                            <?php endfor; ?>
                            <?php if ($current_page < $total_pages) : ?>
                                <?php $next_url = fc_get_catalog_page_url($catalog_state, $slug, $current_page + 1); ?>
                                <?php if ($next_url) : ?><a href="<?php echo esc_url($next_url); ?>" aria-label="Halaman berikutnya: <?php echo esc_attr($section['title']); ?>">&rsaquo;</a><?php endif; ?>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
    <?php endforeach;
    endif; ?>
</main>

<?php get_footer(); ?>
