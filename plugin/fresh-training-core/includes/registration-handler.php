<?php

/**
 * Handler pengiriman formulir pendaftaran pelatihan.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

/**
 * Mengambil input string dari request.
 */
function fc_registration_request_string(
    array $input,
    string $key
): string {
    if (
        !isset($input[$key]) ||
        !is_string($input[$key])
    ) {
        return '';
    }

    return trim(wp_unslash($input[$key]));
}

/**
 * Menentukan URL tujuan berdasarkan jenis pendaftaran.
 *
 * @return string|false
 */
function fc_registration_destination(
    string $type,
    array $input
) {
    if ($type === 'enrollment') {
        $training_id = filter_var(
            fc_registration_request_string(
                $input,
                'training_id'
            ),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($training_id === false) {
            return false;
        }

        $training = get_post($training_id);

        if (
            !$training ||
            $training->post_type !== 'training' ||
            $training->post_status !== 'publish' ||
            $training->post_password !== ''
        ) {
            return false;
        }

        return get_permalink($training_id);
    }

    if ($type === 'training_request') {
        $page = get_page_by_path(
            'registration',
            OBJECT,
            'page'
        );

        if (
            !$page ||
            $page->post_status !== 'publish' ||
            $page->post_password !== ''
        ) {
            return false;
        }

        return get_permalink($page->ID);
    }

    return false;
}

/**
 * Menyiapkan input sebelumnya untuk ditampilkan kembali.
 */
function fc_registration_old_input(
    array $input,
    string $type
): array {
    $fields = [
        'company_name'  => 200,
        'contact_name'  => 200,
        'contact_email' => 254,
        'contact_phone' => 40,
        'message'       => 2000,
    ];

    if ($type === 'training_request') {
        $fields['training_title'] = 200;
        $fields['participant_count'] = 5;
    }

    $fields['fc_submission_token'] = 36;

    $old = [];

    foreach ($fields as $key => $limit) {
        $value = fc_registration_request_string(
            $input,
            $key
        );

        $value = $key === 'message'
            ? sanitize_textarea_field($value)
            : sanitize_text_field($value);

        // Jangan menyimpan input yang melebihi batas.
        $old[$key] =
            fc_registration_text_length($value) <= $limit
            ? $value
            : '';
    }

    return $old;
}

function fc_create_registration_once(array $input, string $type, string $token)
{
    global $wpdb;

    $token_hash = hash_hmac('sha256', $type . ':' . $token, wp_salt('auth'));
    $lock_name = 'fc_registration_' . substr(hash('sha256', $wpdb->dbname . ':' . $wpdb->prefix . ':' . $token_hash), 0, 44);
    $locked = $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)', $lock_name));
    if ((string) $locked !== '1') {
        return new WP_Error('registration_busy', 'Pengiriman sedang diproses. Coba lagi beberapa saat.');
    }

    try {
        $existing = get_posts([
            'post_type' => 'fc_registration',
            'post_status' => ['private', 'trash'],
            'posts_per_page' => 1,
            'fields' => 'ids',
            'suppress_filters' => true,
            'meta_query' => [[
                'key' => '_fc_submission_token',
                'value' => $token_hash,
                'compare' => '=',
            ]],
        ]);
        if ($existing) {
            return (int) $existing[0];
        }

        return fc_create_registration($input, $type, $token_hash);
    } finally {
        $owner = $wpdb->get_var($wpdb->prepare('SELECT IS_USED_LOCK(%s)', $lock_name));
        $connection = $wpdb->get_var('SELECT CONNECTION_ID()');
        if ($owner !== null && $connection !== null && (string) $owner === (string) $connection) {
            $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock_name));
        }
    }
}

/**
 * Menyimpan hasil submission sementara.
 */
function fc_registration_store_flash(
    array $flash
): bool {
    if (headers_sent()) {
        return false;
    }

    try {
        $token = bin2hex(random_bytes(32));
    } catch (Throwable $error) {
        return false;
    }

    $key = 'fc_reg_' . hash('sha256', $token);

    $flash['user_id'] = get_current_user_id();

    $stored = set_transient(
        $key,
        $flash,
        5 * MINUTE_IN_SECONDS
    );

    if (!$stored) {
        return false;
    }

    $cookie_set = setcookie(
        'fc_registration_flash',
        $token,
        [
            'expires'  => time() + 300,
            'path'     => COOKIEPATH ?: '/',
            'secure'   => is_ssl(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]
    );

    if (!$cookie_set) {
        delete_transient($key);

        return false;
    }

    return true;
}

/**
 * Mengambil dan menghapus feedback sementara.
 * Panggil sebelum template menghasilkan output HTML.
 */
function fc_registration_take_flash(
    string $type,
    int $training_id = 0
): ?array {
    $token = fc_registration_request_string(
        $_COOKIE,
        'fc_registration_flash'
    );

    if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
        return null;
    }

    nocache_headers();

    $key = 'fc_reg_' . hash('sha256', $token);

    $flash = get_transient($key);

    if (
        !is_array($flash) ||
        ($flash['type'] ?? '') !== $type ||
        ($flash['training_id'] ?? 0) !== $training_id ||
        ($flash['user_id'] ?? -1) !== get_current_user_id()
    ) {
        return null;
    }

    // Hapus feedback setelah digunakan.
    delete_transient($key);

    setcookie(
        'fc_registration_flash',
        '',
        [
            'expires'  => time() - 3600,
            'path'     => COOKIEPATH ?: '/',
            'secure'   => is_ssl(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]
    );

    unset($_COOKIE['fc_registration_flash']);

    return $flash;
}

/**
 * Menangani submission kedua jenis formulir.
 */
function fc_handle_registration_submission(
    string $type
): void {
    nocache_headers();

    // Submission hanya boleh menggunakan HTTP POST.
    if (
        ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
    ) {
        header('Allow: POST');

        wp_die(
            'Metode request tidak diizinkan.',
            'Method Not Allowed',
            ['response' => 405]
        );
    }

    $actions = [
        'enrollment'       => 'fc_submit_enrollment',
        'training_request' => 'fc_submit_training_request',
    ];

    $action = $actions[$type] ?? '';

    if (
        $action === '' ||
        fc_registration_request_string(
            $_POST,
            'action'
        ) !== $action
    ) {
        wp_die(
            'Action pendaftaran tidak valid.',
            'Bad Request',
            ['response' => 400]
        );
    }

    // Verifikasi nonce sesuai jenis formulir.
    $nonce = fc_registration_request_string(
        $_POST,
        '_fc_nonce'
    );

    if (
        $nonce === '' ||
        !wp_verify_nonce($nonce, $action)
    ) {
        wp_die(
            'Verifikasi keamanan gagal. Muat ulang formulir.',
            'Forbidden',
            ['response' => 403]
        );
    }

    $submission_token = fc_registration_request_string($_POST, 'fc_submission_token');
    if (!preg_match('/^[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}$/D', $submission_token)) {
        wp_die('Token pengiriman tidak valid. Muat ulang formulir.', 'Forbidden', ['response' => 403]);
    }

    // Pastikan tujuan redirect tersedia.
    $destination = fc_registration_destination(
        $type,
        $_POST
    );

    if (!$destination) {
        wp_die(
            'Halaman atau pelatihan tidak tersedia.',
            'Bad Request',
            ['response' => 400]
        );
    }

    // Validasi dan penyimpanan melalui service.
    $result = fc_create_registration_once($_POST, $type, $submission_token);

    $training_id = $type === 'enrollment'
        ? (int) fc_registration_request_string(
            $_POST,
            'training_id'
        )
        : 0;

    $flash = [
        'type'        => $type,
        'training_id' => $training_id,
        'status'      => 'success',
        'message'     => $type === 'enrollment'
            ? 'Pendaftaran berhasil dikirim.'
            : 'Pengajuan pelatihan berhasil dikirim.',
        'errors'      => [],
        'old'         => [],
    ];

    if (is_wp_error($result)) {
        $flash['status'] = 'error';
        $flash['message'] =
            'Data gagal dikirim. Silakan periksa kembali.';

        $flash['errors'] = $result->get_error_messages();

        $flash['old'] = fc_registration_old_input(
            $_POST,
            $type
        );
    }

    // Tangani kegagalan penyimpanan feedback.
    if (!fc_registration_store_flash($flash)) {
        if (is_wp_error($result)) {
            wp_die(
                'Pengiriman gagal. Silakan kembali ke formulir.',
                'Submission Failed',
                ['response' => 500]
            );
        }

        wp_die(
            'Data sudah berhasil disimpan. '
                . 'Tidak perlu mengirim ulang formulir.',
            'Submission Successful',
            ['response' => 200]
        );
    }

    // Redirect tanpa membawa informasi pribadi.
    $redirect_url = add_query_arg(
        'fc_feedback',
        '1',
        $destination
    );

    $redirect_url .= $type === 'enrollment'
        ? '#enrollment-form'
        : '#registration-form';

    if (wp_safe_redirect($redirect_url, 303)) {
        exit;
    }

    wp_die(
        is_wp_error($result)
            ? 'Pengiriman gagal. Silakan kembali ke formulir.'
            : 'Data sudah disimpan. Tidak perlu mengirim ulang.',
        'Submission Result',
        ['response' => is_wp_error($result) ? 500 : 200]
    );
}

/**
 * Menangani pendaftaran pelatihan.
 */
function fc_handle_enrollment(): void
{
    fc_handle_registration_submission('enrollment');
}

/**
 * Menangani pengajuan pelatihan baru.
 */
function fc_handle_training_request(): void
{
    fc_handle_registration_submission(
        'training_request'
    );
}

add_action(
    'admin_post_fc_submit_enrollment',
    'fc_handle_enrollment'
);

add_action(
    'admin_post_nopriv_fc_submit_enrollment',
    'fc_handle_enrollment'
);

add_action(
    'admin_post_fc_submit_training_request',
    'fc_handle_training_request'
);

add_action(
    'admin_post_nopriv_fc_submit_training_request',
    'fc_handle_training_request'
);
