<?php

/**
 * Fungsi bantu query katalog pelatihan.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_get_catalog_state(array $input): array
{
    $get_string = static function ($key) use ($input) {
        if (
            !isset($input[$key]) ||
            !is_string($input[$key])
        ) {
            return '';
        }

        return sanitize_text_field(
            wp_unslash($input[$key])
        );
    };

    $get_page = static function ($key) use ($get_string) {
        $page = filter_var(
            $get_string($key),
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 100000,
                ],
            ]
        );

        return $page === false ? 1 : $page;
    };

    $state = [
        'q'                 => $get_string('q'),
        'category'          => '',
        'method'            => '',
        'certification'     => '',
        'location'          => '',
        'sort'              => 'newest',
        'certified_page'    => $get_page('certified_page'),
        'noncertified_page' => $get_page('noncertified_page'),
    ];

    $taxonomies = [
        'category'      => 'training_category',
        'method'        => 'training_method',
        'certification' => 'training_certification',
        'location'      => 'training_location',
    ];

    foreach ($taxonomies as $key => $taxonomy) {
        $slug = sanitize_title($get_string($key));

        if ($slug === '' || !taxonomy_exists($taxonomy)) {
            continue;
        }

        $term = get_term_by('slug', $slug, $taxonomy);

        if ($term && !is_wp_error($term)) {
            $state[$key] = $term->slug;
        }
    }

    $allowed_sorts = [
        'newest',
        'title_asc',
        'start_date_asc',
    ];

    $sort = $get_string('sort');

    if (in_array($sort, $allowed_sorts, true)) {
        $state['sort'] = $sort;
    }

    return $state;
}

function fc_get_catalog_query_args(
    array $state,
    string $section
): array {
    $args = [
        'post_type'           => 'training',
        'post_status'         => 'publish',
        'posts_per_page'      => 12,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => false,
        'orderby'             => [
            'date' => 'DESC',
            'ID'   => 'DESC',
        ],
    ];

    $allowed_sections = [
        'sertifikasi',
        'nonsertifikasi',
    ];

    // Mencegah query untuk section yang tidak didukung.
    if (!in_array($section, $allowed_sections, true)) {
        $args['post__in'] = [0];

        return $args;
    }

    // Menerapkan pagination independen.
    $page_key = $section === 'sertifikasi'
        ? 'certified_page'
        : 'noncertified_page';

    $args['paged'] = $state[$page_key];

    // Mencegah hasil muncul pada section sertifikasi yang bertentangan.
    if (
        $state['certification'] !== '' &&
        $state['certification'] !== $section
    ) {
        $args['post__in'] = [0];

        return $args;
    }

    // Menerapkan kata kunci pencarian.
    if ($state['q'] !== '') {
        $args['s'] = $state['q'];
    }

    // Setiap section katalog wajib memakai filter sertifikasi.
    $tax_query = [
        'relation' => 'AND',
        [
            'taxonomy'         => 'training_certification',
            'field'            => 'slug',
            'terms'            => [$section],
            'include_children' => false,
        ],
    ];

    $filter_taxonomies = [
        'category' => 'training_category',
        'method'   => 'training_method',
        'location' => 'training_location',
    ];

    foreach ($filter_taxonomies as $key => $taxonomy) {
        if ($state[$key] === '') {
            continue;
        }

        $tax_query[] = [
            'taxonomy'         => $taxonomy,
            'field'            => 'slug',
            'terms'            => [$state[$key]],
            'include_children' => false,
        ];
    }

    $args['tax_query'] = $tax_query;

    // Menerapkan pengurutan katalog.
    switch ($state['sort']) {
        case 'title_asc':
            $args['orderby'] = [
                'title' => 'ASC',
                'ID'    => 'DESC',
            ];
            break;

        case 'start_date_asc':
            $args['fc_order_start_date'] = true;
            $args['suppress_filters'] = false;
            break;

        case 'newest':
        default:
            $args['orderby'] = [
                'date' => 'DESC',
                'ID'   => 'DESC',
            ];
            break;
    }

    return $args;
}

/**
 * Mengurutkan pelatihan berdasarkan tanggal mulai yang bersifat opsional.
 */
function fc_catalog_start_date_orderby(
    string $orderby,
    WP_Query $query
): string {
    if (
        $query->get('post_type') !== 'training' ||
        $query->get('fc_order_start_date') !== true
    ) {
        return $orderby;
    }

    global $wpdb;

    $date_expression = $wpdb->prepare(
        "(
            SELECT MIN(NULLIF(TRIM(fc_date.meta_value), ''))
            FROM {$wpdb->postmeta} AS fc_date
            WHERE fc_date.post_id = {$wpdb->posts}.ID
            AND fc_date.meta_key = %s
        )",
        'training_start_date'
    );

    return "
        COALESCE($date_expression, '9999-99-99') ASC,
        {$wpdb->posts}.ID DESC
    ";
}

add_filter(
    'posts_orderby',
    'fc_catalog_start_date_orderby',
    10,
    2
);

/**
 * Membuat URL pagination sambil mempertahankan state katalog.
 */
function fc_get_catalog_page_url(
    array $state,
    string $section,
    int $page
): string {
    $page_keys = [
        'sertifikasi'    => 'certified_page',
        'nonsertifikasi' => 'noncertified_page',
    ];

    if (
        !isset($page_keys[$section]) ||
        $page < 1 ||
        $page > 100000
    ) {
        return '';
    }

    $archive_url = get_post_type_archive_link('training');

    if (!$archive_url) {
        return '';
    }

    // Mengubah nomor halaman hanya pada section yang dipilih.
    $state[$page_keys[$section]] = $page;

    $allowed_keys = [
        'q',
        'category',
        'method',
        'certification',
        'location',
        'sort',
        'certified_page',
        'noncertified_page',
    ];

    $params = [];

    foreach ($allowed_keys as $key) {
        if ($state[$key] === '') {
            continue;
        }

        $params[$key] = rawurlencode(
            (string) $state[$key]
        );
    }

    return add_query_arg($params, $archive_url);
}