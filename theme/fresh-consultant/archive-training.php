<?php
/**
 * Training catalog archive.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

$filter_taxonomies = [
    'training_category'      => 'Kategori',
    'training_method'        => 'Metode',
    'training_certification' => 'Sertifikasi',
    'training_location'      => 'Lokasi',
];

$sections = [
    'sertifikasi'    => ['title' => 'Pelatihan Sertifikasi', 'class' => 'training-catalog__section--certified'],
    'nonsertifikasi' => ['title' => 'Pelatihan Nonsertifikasi', 'class' => 'training-catalog__section--noncertified'],
];

$request_page = get_page_by_path('registration', OBJECT, 'page');
$request_url = $request_page && $request_page->post_status === 'publish' && is_post_publicly_viewable($request_page) && empty($request_page->post_password)
    ? get_permalink($request_page->ID)
    : false;

get_header();
?>

<main id="main-content" class="training-catalog">
    <section class="training-catalog__hero" aria-labelledby="catalog-title">
        <div class="fc-container training-catalog__hero-inner">
            <p class="training-catalog__eyebrow">Program Pelatihan</p>
            <h1 id="catalog-title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
            <p class="training-catalog__hero-description">Jelajahi program pelatihan yang tersedia dan temukan topik yang sesuai dengan kebutuhan Anda.</p>
            <?php if ($request_url) : ?>
                <a class="fc-button training-catalog__request-cta" href="<?php echo esc_url($request_url); ?>">Ajukan Pelatihan</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="training-catalog__discovery" aria-labelledby="catalog-discovery-title">
        <div class="fc-container">
            <h2 id="catalog-discovery-title" class="training-catalog__visually-hidden">Temukan pelatihan</h2>
            <p id="catalog-controls-note" class="training-catalog__notice">Pencarian, filter, dan pengurutan belum tersedia. Kontrol berikut hanya pratinjau tampilan.</p>
            <form class="training-catalog__controls" aria-describedby="catalog-controls-note">
                <div class="training-catalog__search">
                    <label for="catalog-search" class="training-catalog__visually-hidden">Cari pelatihan atau kompetensi</label>
                    <input id="catalog-search" type="search" placeholder="Cari pelatihan atau kompetensi..." disabled>
                    <button type="button" class="fc-button" disabled>Cari Pelatihan</button>
                </div>
                <div class="training-catalog__filters">
                    <?php foreach ($filter_taxonomies as $taxonomy => $label) : ?>
                        <?php
                        $terms = taxonomy_exists($taxonomy)
                            ? get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC'])
                            : [];
                        $terms = is_wp_error($terms) ? [] : $terms;
                        ?>
                        <div class="training-catalog__filter">
                            <label for="catalog-<?php echo esc_attr($taxonomy); ?>"><?php echo esc_html($label); ?></label>
                            <select id="catalog-<?php echo esc_attr($taxonomy); ?>" disabled>
                                <option value=""><?php echo esc_html($terms ? 'Semua ' . $label : 'Belum ada pilihan'); ?></option>
                                <?php foreach ($terms as $term) : ?>
                                    <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endforeach; ?>
                    <div class="training-catalog__filter">
                        <label for="catalog-sort">Urutkan</label>
                        <select id="catalog-sort" disabled>
                            <option>Terbaru</option>
                            <option>Judul A–Z</option>
                            <option>Tanggal mulai terdekat</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <?php foreach ($sections as $slug => $section) : ?>
        <?php
        $trainings = new WP_Query([
            'post_type'      => 'training',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'orderby'       => ['date' => 'DESC', 'ID' => 'DESC'],
            'no_found_rows'  => true,
            'tax_query'      => [
                [
                    'taxonomy'         => 'training_certification',
                    'field'            => 'slug',
                    'terms'            => $slug,
                    'include_children' => false,
                ],
            ],
        ]);
        ?>
        <section class="training-catalog__section <?php echo esc_attr($section['class']); ?>" aria-labelledby="catalog-<?php echo esc_attr($slug); ?>-title">
            <div class="fc-container">
                <h2 id="catalog-<?php echo esc_attr($slug); ?>-title" class="training-catalog__section-title"><?php echo esc_html($section['title']); ?></h2>
                <?php if ($trainings->have_posts()) : ?>
                    <div class="training-catalog__grid">
                        <?php while ($trainings->have_posts()) : $trainings->the_post(); ?>
                            <?php get_template_part('template-parts/training-card'); ?>
                        <?php endwhile; ?>
                    </div>
                <?php else : ?>
                    <p class="training-catalog__empty">Belum ada pelatihan dalam kategori ini.</p>
                <?php endif; ?>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endforeach; ?>
</main>

<?php get_footer(); ?>
