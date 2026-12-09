<?php
/**
 * Layanan import data demo bersama untuk WP-CLI dan WordPress Admin.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_demo_dataset()
{
    return require plugin_dir_path(__DIR__) . 'demo-data/trainings.php';
}

function fc_demo_date_label($date)
{
    $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $value = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    return $value->format('j') . ' ' . $months[(int) $value->format('n')] . ' ' . $value->format('Y');
}

function fc_validate_demo_dataset($trainings)
{
    $taxonomies = ['training_category', 'training_method', 'training_certification', 'training_location'];
    $meta_keys = ['training_start_date', 'training_end_date', 'training_certificate', 'training_curriculum', 'training_requirements', 'training_facilities', 'training_learning_methods', 'training_schedules'];
    if (!post_type_exists('training')) {
        return new WP_Error('fc_demo_setup', 'Post type training belum terdaftar. Aktifkan plugin terlebih dahulu.');
    }
    foreach ($taxonomies as $taxonomy) {
        if (!taxonomy_exists($taxonomy) || !is_object_in_taxonomy('training', $taxonomy)) {
            return new WP_Error('fc_demo_setup', 'Taxonomy belum tersedia: ' . $taxonomy);
        }
    }
    if (!is_array($trainings) || count($trainings) !== 26) {
        return new WP_Error('fc_demo_dataset', 'Dataset harus berisi tepat 26 pelatihan.');
    }

    $seen = [];
    $counts = ['sertifikasi' => 0, 'nonsertifikasi' => 0];
    foreach ($trainings as $index => $training) {
        $label = 'Data ke-' . ($index + 1);
        if (!is_array($training) || array_keys($training) !== ['demo_id', 'title', 'content', 'excerpt', 'terms', 'meta']) {
            return new WP_Error('fc_demo_dataset', $label . ': struktur data tidak sesuai.');
        }
        foreach (['demo_id', 'title', 'content', 'excerpt'] as $key) {
            if (!is_string($training[$key]) || trim($training[$key]) === '') {
                return new WP_Error('fc_demo_dataset', $label . ': field ' . $key . ' kosong.');
            }
        }
        $demo_id = $training['demo_id'];
        if (!preg_match('/^fc-demo-training-\d{2}$/D', $demo_id) || isset($seen[$demo_id])) {
            return new WP_Error('fc_demo_dataset', $label . ': demo_id tidak valid atau duplikat.');
        }
        $seen[$demo_id] = true;
        if (!is_array($training['terms']) || array_keys($training['terms']) !== $taxonomies || !is_array($training['meta']) || array_keys($training['meta']) !== $meta_keys) {
            return new WP_Error('fc_demo_dataset', $demo_id . ': taxonomy atau metadata tidak sesuai.');
        }
        foreach ($training['terms'] as $term) {
            if (!is_array($term) || array_keys($term) !== ['slug', 'name'] || !is_string($term['slug']) || !is_string($term['name']) || $term['slug'] === '' || trim($term['name']) === '' || sanitize_title($term['slug']) !== $term['slug']) {
                return new WP_Error('fc_demo_dataset', $demo_id . ': term tidak valid.');
            }
        }
        $status = $training['terms']['training_certification']['slug'];
        if (!isset($counts[$status])) {
            return new WP_Error('fc_demo_dataset', $demo_id . ': status sertifikasi tidak valid.');
        }
        $counts[$status]++;
        foreach ($training['meta'] as $key => $value) {
            $empty_certificate = $key === 'training_certificate' && $value === '';
            if (!is_string($value) || (trim($value) === '' && !$empty_certificate)) {
                return new WP_Error('fc_demo_dataset', $demo_id . ': metadata ' . $key . ' kosong.');
            }
        }
        $start = $training['meta']['training_start_date'];
        $end = $training['meta']['training_end_date'];
        foreach ([$start, $end] as $date) {
            $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if (!$parsed || $parsed->format('Y-m-d') !== $date) {
                return new WP_Error('fc_demo_dataset', $demo_id . ': tanggal tidak valid.');
            }
        }
        if ($end < $start) {
            return new WP_Error('fc_demo_dataset', $demo_id . ': tanggal selesai mendahului tanggal mulai.');
        }
        $expected_date = fc_demo_date_label($start) . ' - ' . fc_demo_date_label($end);
        foreach (explode("\n", $training['meta']['training_schedules']) as $schedule) {
            $cells = array_map('trim', explode('|', $schedule));
            if (count($cells) !== 3 || in_array('', $cells, true) || $cells[0] !== $expected_date || $cells[2] !== $training['terms']['training_location']['name']) {
                return new WP_Error('fc_demo_dataset', $demo_id . ': jadwal tidak sesuai dengan tanggal atau lokasi.');
            }
        }
    }
    if ($counts !== ['sertifikasi' => 13, 'nonsertifikasi' => 13]) {
        return new WP_Error('fc_demo_dataset', 'Dataset harus berisi 13 pelatihan per status sertifikasi.');
    }
    return true;
}

function fc_find_demo_posts($demo_id)
{
    $query = [
        'post_type' => 'training',
        'post_status' => array_values(get_post_stati()),
        'posts_per_page' => 2,
        'fields' => 'ids',
        'suppress_filters' => true,
    ];
    $by_marker = get_posts($query + [
        'meta_query' => [['key' => '_fc_demo_id', 'value' => $demo_id, 'compare' => '=']],
    ]);
    // Slug juga menemukan draft ketika penulisan metadata pertama gagal.
    $by_slug = get_posts($query + ['name' => $demo_id]);
    return array_values(array_unique(array_merge($by_marker, $by_slug)));
}

function fc_demo_import_lock_is_owned($lock_name)
{
    global $wpdb;

    $owner = $wpdb->get_var($wpdb->prepare('SELECT IS_USED_LOCK(%s)', $lock_name));
    $connection = $wpdb->get_var('SELECT CONNECTION_ID()');

    return $owner !== null && $connection !== null && (string) $owner === (string) $connection;
}

function fc_import_demo_trainings()
{
    global $wpdb;

    $result = ['created' => 0, 'skipped' => 0, 'failed' => 0, 'errors' => []];
    $trainings = fc_demo_dataset();
    $valid = fc_validate_demo_dataset($trainings);
    if (is_wp_error($valid)) {
        $result['failed'] = count($trainings);
        $result['errors'][] = $valid->get_error_message();
        return $result;
    }
    // Named lock MySQL/MariaDB bersifat atomik dan dimiliki koneksi database ini.
    $lock_name = 'fc_demo_' . md5($wpdb->dbname . ':' . $wpdb->prefix);
    $acquired = $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock_name));
    if ((string) $acquired !== '1') {
        $result['failed'] = count($trainings);
        $result['errors'][] = 'Import lain sedang berjalan atau database tidak dapat memperoleh lock. Coba lagi setelah proses lain selesai.';
        return $result;
    }
    try {
        foreach ($trainings as $index => $training) {
            if (!fc_demo_import_lock_is_owned($lock_name)) {
                $result['failed'] += count($trainings) - $index;
                $result['errors'][] = 'Koneksi database kehilangan lock impor. Proses dihentikan; periksa data parsial sebelum mengulang.';
                break;
            }
            $demo_id = $training['demo_id'];
            $existing = fc_find_demo_posts($demo_id);
            if (count($existing) > 1) {
                $result['failed']++;
                $result['errors'][] = $demo_id . ': identifier duplikat sudah ada. Periksa secara manual.';
                continue;
            }
            if ($existing) {
                $post_id = (int) $existing[0];
                if (get_post_meta($post_id, '_fc_demo_id', true) !== $demo_id) {
                    $result['failed']++;
                    $result['errors'][] = $demo_id . ': slug sudah dipakai oleh post ' . $post_id . '. Periksa secara manual.';
                } elseif (get_post_meta($post_id, '_fc_demo_complete', true) === '1') {
                    $result['skipped']++;
                } else {
                    $result['failed']++;
                    $result['errors'][] = $demo_id . ': data belum lengkap pada post ' . $post_id . '. Periksa secara manual.';
                }
                continue;
            }

            $post_id = wp_insert_post([
                'post_type' => 'training', 'post_status' => 'draft',
                'post_name' => $demo_id,
                'post_title' => $training['title'], 'post_content' => $training['content'],
                'post_excerpt' => $training['excerpt'],
            ], true);
            if (is_wp_error($post_id) || !$post_id) {
                $result['failed']++;
                $result['errors'][] = $demo_id . ': gagal membuat draft' . (is_wp_error($post_id) ? ' (' . $post_id->get_error_message() . ')' : '') . '.';
                continue;
            }
            if (!update_post_meta($post_id, '_fc_demo_id', $demo_id)) {
                $result['failed']++;
                $result['errors'][] = $demo_id . ': gagal menyimpan identifier pada draft ' . $post_id . '. Periksa draft tersebut sebelum mengulang.';
                continue;
            }

            $failure = '';
            foreach ($training['terms'] as $taxonomy => $term_data) {
                $term = get_term_by('slug', $term_data['slug'], $taxonomy);
                if (!$term) {
                    $created_term = wp_insert_term($term_data['name'], $taxonomy, ['slug' => $term_data['slug']]);
                    if (is_wp_error($created_term)) {
                        $failure = $created_term->get_error_message();
                        break;
                    }
                    $term_id = (int) $created_term['term_id'];
                } else {
                    $term_id = (int) $term->term_id;
                }
                $assigned = wp_set_object_terms($post_id, [$term_id], $taxonomy, false);
                if (is_wp_error($assigned) || count($assigned) !== 1) {
                    $failure = is_wp_error($assigned) ? $assigned->get_error_message() : 'Gagal menetapkan term.';
                    break;
                }
            }
            if ($failure === '') {
                foreach ($training['meta'] as $key => $value) {
                    // Sertifikat kosong bersifat opsional dan tidak disimpan sebagai baris postmeta, sesuai Meta Box Admin.
                    if ($key === 'training_certificate' && $value === '') {
                        continue;
                    }
                    if (!update_post_meta($post_id, $key, wp_slash($value))) {
                        $failure = 'Gagal menyimpan metadata ' . $key . '.';
                        break;
                    }
                }
            }
            if ($failure === '') {
                $published = wp_update_post(['ID' => $post_id, 'post_status' => 'publish'], true);
                if (is_wp_error($published) || !$published || get_post_status($post_id) !== 'publish') {
                    $failure = is_wp_error($published) ? $published->get_error_message() : 'Gagal menerbitkan pelatihan.';
                }
            }
            if ($failure === '' && !update_post_meta($post_id, '_fc_demo_complete', '1')) {
                $failure = 'Gagal menyimpan penanda selesai.';
            }
            if ($failure !== '') {
                wp_update_post(['ID' => $post_id, 'post_status' => 'draft']);
                $result['failed']++;
                $result['errors'][] = $demo_id . ': ' . $failure . ' Periksa draft ' . $post_id . ' sebelum mengulang.';
                continue;
            }
            $result['created']++;
        }
    } finally {
        if (fc_demo_import_lock_is_owned($lock_name)) {
            $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock_name));
        }
    }
    return $result;
}
