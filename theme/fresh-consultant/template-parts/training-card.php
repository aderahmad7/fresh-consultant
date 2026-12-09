<?php

/**
 * Template part untuk menampilkan kartu pelatihan.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

$training_id = get_the_ID();

$title = get_the_title();
$permalink = get_permalink();

$categories = get_the_terms(
    $training_id,
    'training_category'
);

$methods = get_the_terms(
    $training_id,
    'training_method'
);

$certifications = get_the_terms(
    $training_id,
    'training_certification'
);

$locations = get_the_terms(
    $training_id,
    'training_location'
);

$start_date = get_post_meta(
    $training_id,
    'training_start_date',
    true
);

$end_date = get_post_meta(
    $training_id,
    'training_end_date',
    true
);

$term_names = static function ($terms) {
    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    return implode(', ', wp_list_pluck($terms, 'name'));
};

$category_label = $term_names($categories);
$method_label = $term_names($methods);
$certification_label = $term_names($certifications);
$location_label = $term_names($locations);

$format_date = static function ($value) {
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return '';
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        return '';
    }

    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
};

$formatted_start = $format_date($start_date);
$formatted_end = $format_date($end_date);
$date_label = $formatted_start;
if ($formatted_end && $end_date !== $start_date) {
    $date_label = $date_label ? $date_label . ' – ' . $formatted_end : $formatted_end;
}

$is_noncertified = !is_wp_error($certifications) && is_array($certifications)
    && in_array('nonsertifikasi', wp_list_pluck($certifications, 'slug'), true);
$thumbnail_id = get_post_thumbnail_id($training_id);
$thumbnail_alt = $thumbnail_id ? get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) : '';
$thumbnail_alt = $thumbnail_alt ?: $title;
$thumbnail_image = $thumbnail_id
    ? wp_get_attachment_image($thumbnail_id, 'medium_large', false, ['alt' => $thumbnail_alt, 'loading' => 'lazy'])
    : '';
$default_image = '/assets/images/Construction Team Reviewing Tablet.webp';
?>

<article class="training-card">

    <div class="training-card__image">

        <?php if ($thumbnail_image) : ?>

            <?php echo $thumbnail_image; // WordPress menghasilkan markup gambar. ?>

        <?php elseif (is_file(get_theme_file_path($default_image))) : ?>

            <img src="<?php echo esc_url(get_theme_file_uri($default_image)); ?>" width="1448" height="1086" alt="Ilustrasi umum pekerja konstruksi, bukan dokumentasi pelatihan ini" loading="lazy" decoding="async">

        <?php else : ?>

            <div class="training-card__placeholder">
                <span>Foto pelatihan belum tersedia</span>
            </div>

        <?php endif; ?>

        <?php if ($method_label) : ?>
            <span class="training-card__method"><?php echo esc_html($method_label); ?></span>
        <?php endif; ?>

    </div>

    <div class="training-card__body">

        <?php if ($certification_label) : ?>
            <span class="training-card__badge<?php echo $is_noncertified ? ' training-card__badge--noncertified' : ''; ?>">
                <?php echo esc_html($certification_label); ?>
            </span>
        <?php endif; ?>

        <h3 class="training-card__title">
            <a href="<?php echo esc_url($permalink); ?>">
                <?php echo esc_html($title); ?>
            </a>
        </h3>

        <div class="training-card__meta">

            <?php if ($category_label || $location_label) : ?>
                <p><?php echo esc_html(implode('  |  ', array_filter([$category_label, $location_label]))); ?></p>
            <?php endif; ?>

            <?php if ($date_label) : ?>
                <p class="training-card__date">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18"/></svg>
                    <?php echo esc_html($date_label); ?>
                </p>
            <?php endif; ?>

        </div>

        <a
            class="training-card__detail"
            aria-label="<?php echo esc_attr('Lihat detail pelatihan: ' . $title); ?>"
            href="<?php echo esc_url($permalink); ?>">
            Lihat Detail
        </a>

    </div>

</article>
