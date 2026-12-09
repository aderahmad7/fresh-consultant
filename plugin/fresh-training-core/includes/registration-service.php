<?php

/**
 * Service penyimpanan data pendaftaran pelatihan.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

/**
 * Memvalidasi dan menyimpan data pendaftaran.
 *
 * @param array  $input Data request dengan WordPress slashing.
 * @param string $type  Jenis pendaftaran yang ditentukan server.
 * @return int|WP_Error ID pendaftaran atau kesalahan.
 */
function fc_create_registration(
    array $input,
    string $type,
    string $token_hash = ''
) {
    // Validasi data sebelum melakukan penyimpanan.
    $data = fc_validate_registration($input, $type);

    if (is_wp_error($data)) {
        return $data;
    }

    if ($token_hash !== '') {
        $data['_fc_submission_token'] = $token_hash;
    }

    // Gunakan judul generik tanpa informasi pribadi.
    $title = $type === 'enrollment'
        ? 'Pendaftaran Pelatihan'
        : 'Pengajuan Pelatihan';

    $registration_id = wp_insert_post([
        'post_type'      => 'fc_registration',
        'post_status'    => 'private',
        'post_title'     => $title,
        'post_content'   => '',
        'comment_status' => 'closed',
        'ping_status'    => 'closed',
    ], true);

    if (
        is_wp_error($registration_id) ||
        !$registration_id
    ) {
        return new WP_Error(
            'registration_storage_failed',
            'Data pendaftaran gagal disimpan.'
        );
    }

    // Simpan hanya metadata yang telah lolos validasi.
    foreach ($data as $key => $value) {
        $meta_id = add_post_meta(
            $registration_id,
            $key,
            wp_slash($value),
            true
        );

        if ($meta_id === false) {
            // Hapus record jika penyimpanan metadata gagal.
            $deleted = wp_delete_post(
                $registration_id,
                true
            );

            if (!$deleted) {
                error_log(
                    '[Fresh Training Core] Gagal membersihkan '
                        . 'record pendaftaran ID: '
                        . $registration_id
                );

                return new WP_Error(
                    'registration_cleanup_failed',
                    'Data pendaftaran gagal disimpan.'
                );
            }

            return new WP_Error(
                'registration_metadata_failed',
                'Data pendaftaran gagal disimpan.'
            );
        }
    }

    return (int) $registration_id;
}
