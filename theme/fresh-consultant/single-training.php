<?php

/**
 * Tampilan detail satu pelatihan.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

// Periksa ketersediaan layanan pendaftaran.
$training = get_queried_object();

$enrollment_available =
    function_exists('fc_registration_take_flash')
    && function_exists('fc_handle_enrollment')
    && $training instanceof WP_Post
    && $training->post_type === 'training'
    && $training->post_status === 'publish'
    && $training->post_password === ''
    && !is_preview();

$enrollment_feedback = null;

if ($enrollment_available) {
    // Halaman memuat nonce dan kemungkinan data pribadi.
    nocache_headers();

    $enrollment_feedback = fc_registration_take_flash(
        'enrollment',
        (int) $training->ID
    );
}

$enrollment_old = $enrollment_feedback['old'] ?? [];
$enrollment_submission_token = !empty($enrollment_old['fc_submission_token']) ? $enrollment_old['fc_submission_token'] : wp_generate_uuid4();

get_header();
?>

<main class="training-detail" id="main-content">
    <?php while (have_posts()) : the_post(); ?>
        <?php
        $training_id = get_the_ID();
        $training_title = get_the_title();
        $archive_url = get_post_type_archive_link('training');

        $term_names = static function ($taxonomy) use ($training_id) {
            $terms = get_the_terms($training_id, $taxonomy);
            return (empty($terms) || is_wp_error($terms)) ? '' : implode(', ', wp_list_pluck($terms, 'name'));
        };

        $categories = get_the_terms($training_id, 'training_category');
        $category_ids = (empty($categories) || is_wp_error($categories)) ? [] : array_map('intval', wp_list_pluck($categories, 'term_id'));
        $category_label = $term_names('training_category');
        $method_label = $term_names('training_method');
        $certification_label = $term_names('training_certification');
        $location_label = $term_names('training_location');

        $format_date = static function ($value) {
            if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
                return '';
            }
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) {
                return '';
            }
            $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
        };

        $start_date = get_post_meta($training_id, 'training_start_date', true);
        $end_date = get_post_meta($training_id, 'training_end_date', true);
        $date_label = $format_date($start_date);
        $end_label = $format_date($end_date);
        if ($end_label && $end_date !== $start_date) {
            $date_label = $date_label ? $date_label . ' – ' . $end_label : $end_label;
        }

        $lines = static function ($value) {
            if (!is_string($value) || trim($value) === '') {
                return [];
            }
            $items = preg_split('/\r\n|\r|\n/', $value);
            return array_values(array_filter(array_map('trim', $items), static function ($item) {
                return $item !== '';
            }));
        };

        $certificate = trim((string) get_post_meta($training_id, 'training_certificate', true));
        $curriculum_raw = str_replace(["\r\n", "\r"], "\n", (string) get_post_meta($training_id, 'training_curriculum', true));
        $curriculum = [];
        foreach (preg_split('/\n\s*\n/', trim($curriculum_raw)) as $block) {
            $group_lines = $lines($block);
            if ($group_lines) {
                $curriculum[] = ['heading' => array_shift($group_lines), 'items' => $group_lines];
            }
        }

        $lists = [
            'requirements' => $lines(get_post_meta($training_id, 'training_requirements', true)),
            'facilities'   => $lines(get_post_meta($training_id, 'training_facilities', true)),
            'methods'      => $lines(get_post_meta($training_id, 'training_learning_methods', true)),
        ];

        $schedule_rows = [];
        $invalid_schedule = false;
        foreach ($lines(get_post_meta($training_id, 'training_schedules', true)) as $schedule_line) {
            $cells = array_map('trim', explode('|', $schedule_line));
            if (count($cells) !== 3 || in_array('', $cells, true)) {
                $invalid_schedule = true;
                continue;
            }
            $schedule_rows[] = $cells;
        }

        $has_overview = trim(wp_strip_all_tags(get_the_content())) !== '';
        $has_schedule = $schedule_rows || $invalid_schedule;
        $thumbnail_id = get_post_thumbnail_id($training_id);
        $thumbnail_alt = $thumbnail_id ? get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) : '';
        $thumbnail_alt = $thumbnail_alt ?: $training_title;
        $hero_image = $thumbnail_id
            ? wp_get_attachment_image($thumbnail_id, 'large', false, ['alt' => $thumbnail_alt, 'loading' => 'eager', 'fetchpriority' => 'high'])
            : '';
        $default_image = '/assets/images/Construction Team Reviewing Tablet.webp';
        ?>

        <article class="training-detail__article">
            <div class="fc-container">
                <nav class="training-detail__breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                    <?php if ($archive_url) : ?>
                        <span aria-hidden="true">/</span><a href="<?php echo esc_url($archive_url); ?>">Pelatihan</a>
                    <?php endif; ?>
                    <span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html($training_title); ?></span>
                </nav>

                <header class="training-detail__hero">
                    <div class="training-detail__hero-copy">
                        <?php if ($certification_label) : ?>
                            <p class="training-detail__classification"><?php echo esc_html($certification_label); ?></p>
                        <?php endif; ?>
                        <h1><?php echo esc_html($training_title); ?></h1>
                        <?php if ($certificate) : ?>
                            <p class="training-detail__certificate"><?php echo esc_html($certificate); ?></p>
                        <?php endif; ?>
                        <a class="fc-button training-detail__cta" href="#enrollment-form">Daftar Pelatihan Sekarang</a>
                    </div>
                    <div class="training-detail__hero-image">
                        <?php if ($hero_image) : ?>
                            <?php echo $hero_image; // WordPress menghasilkan markup gambar. ?>
                        <?php elseif (is_file(get_theme_file_path($default_image))) : ?>
                            <img src="<?php echo esc_url(get_theme_file_uri($default_image)); ?>" width="1448" height="1086" alt="Ilustrasi umum pekerja konstruksi, bukan dokumentasi pelatihan ini" loading="eager" fetchpriority="high" decoding="async">
                        <?php else : ?>
                            <div class="training-detail__image-placeholder" role="img" aria-label="Foto pelatihan belum tersedia">Foto pelatihan belum tersedia</div>
                        <?php endif; ?>
                    </div>
                </header>
            </div>

            <?php if ($date_label || $method_label || $category_label || $location_label) : ?>
                <div class="training-detail__facts">
                    <dl class="fc-container training-detail__facts-inner">
                        <?php foreach (['Tanggal' => $date_label, 'Metode' => $method_label, 'Kategori' => $category_label, 'Lokasi' => $location_label] as $label => $value) : ?>
                            <?php if ($value) : ?>
                                <div>
                                    <dt><?php echo esc_html($label); ?></dt>
                                    <dd><?php echo esc_html($value); ?></dd>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </dl>
                </div>
            <?php endif; ?>

            <?php if ($has_overview || $curriculum || $lists['requirements'] || $lists['facilities'] || $lists['methods'] || $has_schedule) : ?>
                <nav class="training-detail__section-nav" aria-label="Bagian pelatihan">
                    <div class="fc-container training-detail__section-links">
                        <?php foreach (
                            [
                                'overview' => ['Tentang', $has_overview],
                                'curriculum' => ['Kurikulum', (bool) $curriculum],
                                'requirements' => ['Persyaratan', (bool) $lists['requirements']],
                                'facilities' => ['Fasilitas', (bool) $lists['facilities']],
                                'methods' => ['Metode Pembelajaran', (bool) $lists['methods']],
                                'schedule' => ['Jadwal', (bool) $has_schedule],
                            ] as $anchor => [$label, $available]
                        ) : ?>
                            <?php if ($available) : ?>
                                <a href="#training-<?php echo esc_attr($anchor); ?>"><?php echo esc_html($label); ?></a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </nav>
            <?php endif; ?>

            <div class="fc-container training-detail__content-layout">
                <div class="training-detail__content">
                    <?php if ($has_overview) : ?>
                        <section id="training-overview" class="training-detail__section" aria-labelledby="training-overview-title">
                            <h2 id="training-overview-title">Tentang Pelatihan</h2>
                            <div class="training-detail__prose"><?php the_content(); ?></div>
                        </section>
                    <?php endif; ?>

                    <?php if ($curriculum) : ?>
                        <section id="training-curriculum" class="training-detail__section" aria-labelledby="training-curriculum-title">
                            <h2 id="training-curriculum-title">Modul yang Dipelajari</h2>
                            <div class="training-detail__curriculum">
                                <?php foreach ($curriculum as $group) : ?>
                                    <?php if ($group['items']) : ?>
                                        <details>
                                            <summary><?php echo esc_html($group['heading']); ?></summary>
                                            <ul><?php foreach ($group['items'] as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ul>
                                        </details>
                                    <?php else : ?>
                                        <p class="training-detail__single-module"><?php echo esc_html($group['heading']); ?></p>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php foreach (
                        [
                            'requirements' => 'Persyaratan Peserta',
                            'facilities' => 'Fasilitas',
                            'methods' => 'Metode Pembelajaran',
                        ] as $key => $heading
                    ) : ?>
                        <?php if ($lists[$key]) : ?>
                            <section id="training-<?php echo esc_attr($key); ?>" class="training-detail__section" aria-labelledby="training-<?php echo esc_attr($key); ?>-title">
                                <h2 id="training-<?php echo esc_attr($key); ?>-title"><?php echo esc_html($heading); ?></h2>
                                <ul class="training-detail__list">
                                    <?php foreach ($lists[$key] as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
                                </ul>
                            </section>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if ($has_schedule) : ?>
                        <section id="training-schedule" class="training-detail__section" aria-labelledby="training-schedule-title">
                            <h2 id="training-schedule-title">Jadwal Pelatihan Tersedia</h2>
                            <?php if ($schedule_rows) : ?>
                                <div class="training-detail__table-scroll" tabindex="0" role="region" aria-label="Tabel jadwal pelatihan">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Tempat</th>
                                                <th scope="col">Lokasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($schedule_rows as $row) : ?>
                                                <tr><?php foreach ($row as $cell) : ?><td><?php echo esc_html($cell); ?></td><?php endforeach; ?></tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                            <?php if ($invalid_schedule) : ?>
                                <p class="training-detail__schedule-warning">Sebagian jadwal belum lengkap. Pengelola perlu memeriksa format “Tanggal | Tempat | Lokasi” pada data pelatihan.</p>
                            <?php endif; ?>
                        </section>
                    <?php endif; ?>
                </div>

                <aside
                    id="enrollment-form"
                    class="training-detail__registration"
                    aria-labelledby="enrollment-form-title">
                    <h2 id="enrollment-form-title">
                        Pendaftaran Peserta
                    </h2>

                    <?php if (!$enrollment_available) : ?>

                        <p>
                            Pendaftaran online untuk pelatihan ini
                            belum tersedia.
                        </p>

                    <?php else : ?>

                        <p>
                            Daftar sebagai peserta untuk pelatihan ini.
                        </p>

                        <?php if ($enrollment_feedback) : ?>

                            <?php
                            $is_success =
                                $enrollment_feedback['status'] === 'success';
                            ?>

                            <div
                                class="training-detail__feedback <?php
                                                                    echo $is_success
                                                                        ? 'is-success'
                                                                        : 'is-error';
                                                                    ?>"
                                role="<?php
                                        echo $is_success ? 'status' : 'alert';
                                        ?>"
                                data-registration-notice>
                                <p>
                                    <?php echo esc_html(
                                        $enrollment_feedback['message']
                                    ); ?>
                                </p>

                                <?php if (
                                    !$is_success &&
                                    !empty($enrollment_feedback['errors'])
                                ) : ?>
                                    <ul>
                                        <?php foreach (
                                            $enrollment_feedback['errors']
                                            as $error
                                        ) : ?>
                                            <li>
                                                <?php echo esc_html($error); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <button
                                    class="training-detail__feedback-dismiss"
                                    type="button"
                                    aria-label="Tutup notifikasi"
                                    data-registration-dismiss
                                    hidden>&times;</button>
                            </div>

                        <?php endif; ?>

                        <form
                            method="post"
                            data-registration-submit-once
                            action="<?php echo esc_url(
                                        admin_url('admin-post.php')
                                    ); ?>">
                            <input
                                type="hidden"
                                name="action"
                                value="fc_submit_enrollment">

                            <input type="hidden" name="fc_submission_token" value="<?php echo esc_attr($enrollment_submission_token); ?>">

                            <input
                                type="hidden"
                                name="training_id"
                                value="<?php echo esc_attr($training_id); ?>">

                            <?php wp_nonce_field(
                                'fc_submit_enrollment',
                                '_fc_nonce',
                                false
                            ); ?>

                            <fieldset>
                                <legend class="training-detail__sr-only">
                                    Formulir pendaftaran peserta
                                </legend>

                                <?php
                                $enrollment_fields = [
                                    'contact_name' => [
                                        'label'        => 'Nama Lengkap',
                                        'type'         => 'text',
                                        'maxlength'    => 200,
                                        'autocomplete' => 'name',
                                    ],
                                    'company_name' => [
                                        'label'        => 'Nama Perusahaan',
                                        'type'         => 'text',
                                        'maxlength'    => 200,
                                        'autocomplete' => 'organization',
                                    ],
                                    'contact_email' => [
                                        'label'        => 'Email',
                                        'type'         => 'email',
                                        'maxlength'    => 254,
                                        'autocomplete' => 'email',
                                    ],
                                    'contact_phone' => [
                                        'label'        => 'No. HP',
                                        'type'         => 'tel',
                                        'maxlength'    => 40,
                                        'autocomplete' => 'tel',
                                    ],
                                ];
                                ?>

                                <?php foreach (
                                    $enrollment_fields as $name => $field
                                ) : ?>

                                    <div class="training-detail__field">
                                        <label for="enrollment-<?php
                                                                echo esc_attr($name);
                                                                ?>">
                                            <?php echo esc_html(
                                                $field['label']
                                            ); ?> *
                                        </label>

                                        <input
                                            id="enrollment-<?php
                                                            echo esc_attr($name);
                                                            ?>"
                                            name="<?php echo esc_attr($name); ?>"
                                            type="<?php echo esc_attr(
                                                        $field['type']
                                                    ); ?>"
                                            maxlength="<?php echo esc_attr(
                                                            $field['maxlength']
                                                        ); ?>"
                                            autocomplete="<?php echo esc_attr(
                                                                $field['autocomplete']
                                                            ); ?>"
                                            value="<?php echo esc_attr(
                                                        $enrollment_old[$name] ?? ''
                                                    ); ?>"
                                            required>
                                    </div>

                                <?php endforeach; ?>

                                <div class="training-detail__field">
                                    <span class="training-detail__field-label">
                                        Judul Pelatihan
                                    </span>

                                    <p class="training-detail__training-title">
                                        <?php echo esc_html($training_title); ?>
                                    </p>
                                </div>

                                <div class="training-detail__field">
                                    <label for="enrollment-message">
                                        Pesan *
                                    </label>

                                    <textarea
                                        id="enrollment-message"
                                        name="message"
                                        rows="3"
                                        maxlength="2000"
                                        required><?php echo esc_textarea(
                                                        $enrollment_old['message'] ?? ''
                                                    ); ?></textarea>
                                </div>

                                <button type="submit" class="fc-button">
                                    Kirim Pendaftaran
                                </button>
                            </fieldset>
                        </form>

                    <?php endif; ?>
                </aside>
            </div>
        </article>

        <?php
        $related = null;
        if ($category_ids) {
            $related = new WP_Query([
                'post_type'           => 'training',
                'post_status'         => 'publish',
                'posts_per_page'      => 3,
                'post__not_in'        => [$training_id],
                'orderby'            => ['date' => 'DESC', 'ID' => 'DESC'],
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
                'tax_query'           => [[
                    'taxonomy'         => 'training_category',
                    'field'            => 'term_id',
                    'terms'            => $category_ids,
                    'include_children' => false,
                ]],
            ]);
        }
        ?>
        <section class="training-detail__related" aria-labelledby="training-related-title">
            <div class="fc-container">
                <h2 id="training-related-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
                <?php if ($related && $related->have_posts()) : ?>
                    <div class="training-catalog__grid">
                        <?php while ($related->have_posts()) : $related->the_post(); ?>
                            <?php get_template_part('template-parts/training-card'); ?>
                        <?php endwhile; ?>
                    </div>
                <?php else : ?>
                    <p>Belum ada pelatihan terkait untuk kategori ini.</p>
                <?php endif; ?>
            </div>
        </section>
        <?php if ($related) {
            wp_reset_postdata();
        } ?>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
