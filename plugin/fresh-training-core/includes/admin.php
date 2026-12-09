<?php

/**
 * Administrasi pelatihan dan aturan bisnis.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_validate_training_certification($prepared_post, $request)
{
    // Menentukan post yang sedang diproses.
    $post_id = isset($prepared_post->ID)
        ? (int) $prepared_post->ID
        : 0;

    // Menentukan status post yang diminta.
    $status = $prepared_post->post_status
        ?? ($post_id ? get_post_status($post_id) : 'draft');

    // Mengambil term sertifikasi yang dikirim.
    if ($request->has_param('training_certification')) {

        $term_ids = $request->get_param(
            'training_certification'
        );
    } elseif ($post_id) {

        $term_ids = wp_get_object_terms(
            $post_id,
            'training_certification',
            ['fields' => 'ids']
        );

        if (is_wp_error($term_ids)) {
            return $term_ids;
        }
    } else {
        $term_ids = [];
    }

    $term_ids = array_unique(
        array_map('absint', (array) $term_ids)
    );

    // Mencegah lebih dari satu status sertifikasi.
    if (count($term_ids) > 1) {
        return new WP_Error(
            'fc_multiple_certifications',
            'Pilih hanya satu status sertifikasi.',
            ['status' => 400]
        );
    }

    // Mewajibkan status sertifikasi sebelum publikasi.
    if (
        in_array($status, ['publish', 'future'], true) &&
        count($term_ids) !== 1
    ) {
        return new WP_Error(
            'fc_certification_required',
            'Status sertifikasi wajib dipilih.',
            ['status' => 400]
        );
    }

    // Memvalidasi term sertifikasi yang diizinkan.
    foreach ($term_ids as $term_id) {

        $term = get_term(
            $term_id,
            'training_certification'
        );

        if (
            !$term ||
            is_wp_error($term) ||
            !in_array(
                $term->slug,
                ['sertifikasi', 'nonsertifikasi'],
                true
            )
        ) {
            return new WP_Error(
                'fc_invalid_certification',
                'Status sertifikasi tidak valid.',
                ['status' => 400]
            );
        }
    }

    return $prepared_post;
}

add_filter(
    'rest_pre_insert_training',
    'fc_validate_training_certification',
    10,
    2
);

function fc_training_admin_notice(int $post_id, string $message): void
{
    $user_id = get_current_user_id();
    if (!$user_id || !current_user_can('edit_post', $post_id)) {
        return;
    }
    $key = 'fc_training_notice_' . $user_id;
    $notices = get_transient($key);
    $notices = is_array($notices) ? $notices : [];
    $notices[] = ['post_id' => $post_id, 'message' => $message];
    set_transient($key, $notices, 5 * MINUTE_IN_SECONDS);
}

function fc_render_training_admin_notices(): void
{
    $key = 'fc_training_notice_' . get_current_user_id();
    $notices = get_transient($key);
    if (!is_array($notices)) {
        return;
    }
    delete_transient($key);
    foreach ($notices as $notice) {
        if (!current_user_can('edit_post', (int) $notice['post_id'])) {
            continue;
        }
        echo '<div class="notice notice-error is-dismissible"><p>' . esc_html($notice['message']) . '</p></div>';
    }
}
add_action('admin_notices', 'fc_render_training_admin_notices');

function fc_training_has_one_certification(int $post_id): bool
{
    $terms = wp_get_object_terms($post_id, 'training_certification', ['fields' => 'slugs']);
    return !is_wp_error($terms)
        && count($terms) === 1
        && in_array($terms[0], ['sertifikasi', 'nonsertifikasi'], true);
}

function fc_training_revert_invalid_publication(int $post_id): void
{
    if (!in_array(get_post_status($post_id), ['publish', 'future'], true) || fc_training_has_one_certification($post_id)) {
        return;
    }
    // Hindari pemanggilan ulang hook ketika status dikembalikan ke draft.
    remove_action('wp_after_insert_post', 'fc_training_check_after_save', 20);
    $updated = wp_update_post(['ID' => $post_id, 'post_status' => 'draft'], true);
    add_action('wp_after_insert_post', 'fc_training_check_after_save', 20, 2);
    if (is_wp_error($updated) || !$updated) {
        fc_training_admin_notice($post_id, 'Status sertifikasi tidak valid dan publikasi gagal dikembalikan ke draft. Periksa status pelatihan dan pilih tepat satu status sertifikasi.');
        return;
    }
    fc_training_admin_notice($post_id, 'Pelatihan dikembalikan ke draft. Pilih tepat satu status Sertifikasi atau Nonsertifikasi sebelum menerbitkan.');
}

function fc_training_check_after_save(int $post_id, WP_Post $post): void
{
    if ($post->post_type === 'training') {
        fc_training_revert_invalid_publication($post_id);
    }
}
add_action('wp_after_insert_post', 'fc_training_check_after_save', 20, 2);

function fc_training_check_term_change(int $post_id, array $terms, array $tt_ids, string $taxonomy, bool $append, array $old_tt_ids): void
{
    if ($taxonomy !== 'training_certification' || get_post_type($post_id) !== 'training'
        || !in_array(get_post_status($post_id), ['publish', 'future'], true)
        || fc_training_has_one_certification($post_id)) {
        return;
    }
    $previous_ids = [];
    foreach ($old_tt_ids as $tt_id) {
        $term = get_term_by('term_taxonomy_id', (int) $tt_id);
        if ($term && $term->taxonomy === 'training_certification'
            && in_array($term->slug, ['sertifikasi', 'nonsertifikasi'], true)) {
            $previous_ids[] = (int) $term->term_id;
        }
    }
    if (count($previous_ids) === 1) {
        remove_action('set_object_terms', 'fc_training_check_term_change', 20);
        wp_set_object_terms($post_id, $previous_ids, 'training_certification', false);
        add_action('set_object_terms', 'fc_training_check_term_change', 20, 6);
        if (fc_training_has_one_certification($post_id)) {
            fc_training_admin_notice($post_id, 'Perubahan status sertifikasi ditolak. Pelatihan terbit harus memiliki tepat satu status Sertifikasi atau Nonsertifikasi.');
            return;
        }
    }
    fc_training_revert_invalid_publication($post_id);
}
add_action('set_object_terms', 'fc_training_check_term_change', 20, 6);

function fc_training_queue_removed_term_check(int $post_id, array $tt_ids, string $taxonomy): void
{
    if ($taxonomy !== 'training_certification' || get_post_type($post_id) !== 'training') {
        return;
    }
    $GLOBALS['fc_training_pending_certification_checks'][$post_id] = true;
}
add_action('deleted_term_relationships', 'fc_training_queue_removed_term_check', 20, 3);

function fc_training_check_removed_terms(): void
{
    foreach (array_keys($GLOBALS['fc_training_pending_certification_checks'] ?? []) as $post_id) {
        fc_training_revert_invalid_publication((int) $post_id);
    }
}
add_action('shutdown', 'fc_training_check_removed_terms');

function fc_training_check_edited_certification_term(int $term_id): void
{
    $post_ids = get_objects_in_term($term_id, 'training_certification');
    if (is_wp_error($post_ids)) {
        return;
    }
    foreach ($post_ids as $post_id) {
        fc_training_revert_invalid_publication((int) $post_id);
    }
}
add_action('edited_training_certification', 'fc_training_check_edited_certification_term');

function fc_training_check_deleted_certification_term(int $term_id, int $tt_id, WP_Term $term, array $post_ids): void
{
    foreach ($post_ids as $post_id) {
        fc_training_revert_invalid_publication((int) $post_id);
    }
}
add_action('delete_training_certification', 'fc_training_check_deleted_certification_term', 20, 4);
