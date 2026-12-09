<?php

/**
 * Validasi data pendaftaran.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

/**
 * Menghitung panjang nilai field pendaftaran.
 */
function fc_registration_text_length(string $value): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);
}

/**
 * Memvalidasi dan menormalisasi data formulir pendaftaran.
 *
 * @param array  $input Data request dengan slashing WordPress.
 * @param string $type  Jenis pendaftaran yang ditentukan server.
 * @return array|WP_Error
 */
function fc_validate_registration(
    array $input,
    string $type
) {
    $allowed_types = [
        'enrollment',
        'training_request',
    ];

    if (!in_array($type, $allowed_types, true)) {
        return new WP_Error(
            'registration_type',
            'Jenis pendaftaran tidak valid.'
        );
    }

    $errors = new WP_Error();

    $data = [
        'registration_type' => $type,
    ];

    // Membaca string dari request secara aman.
    $get_string = static function ($key) use ($input, $errors) {
        if (!array_key_exists($key, $input)) {
            return '';
        }

        if (!is_string($input[$key])) {
            $errors->add(
                $key,
                'Format input tidak valid.'
            );

            return '';
        }

        return trim(wp_unslash($input[$key]));
    };

    // Memvalidasi field teks satu baris yang wajib.
    $text_fields = [
        'company_name' => [
            'label' => 'Nama perusahaan',
            'max'   => 200,
        ],
        'contact_name' => [
            'label' => 'Nama lengkap',
            'max'   => 200,
        ],
    ];

    if ($type === 'training_request') {
        $text_fields['training_title'] = [
            'label' => 'Judul pelatihan',
            'max'   => 200,
        ];
    }

    foreach ($text_fields as $key => $rules) {
        $value = sanitize_text_field(
            $get_string($key)
        );

        if ($value === '') {
            $errors->add(
                $key,
                $rules['label'] . ' wajib diisi.'
            );
        } elseif (
            fc_registration_text_length($value) > $rules['max']
        ) {
            $errors->add(
                $key,
                $rules['label'] . ' terlalu panjang.'
            );
        }

        $data[$key] = $value;
    }

    // Memvalidasi alamat email.
    $email = $get_string('contact_email');

    if (
        $email === '' ||
        strlen($email) > 254 ||
        !is_email($email)
    ) {
        $errors->add(
            'contact_email',
            'Alamat email tidak valid.'
        );
    }

    $data['contact_email'] = sanitize_email($email);

    // Memvalidasi nomor telepon.
    $phone = $get_string('contact_phone');

    $phone_digits = preg_replace(
        '/[^0-9]/',
        '',
        $phone
    );

    if (
        $phone === '' ||
        strlen($phone) > 40 ||
        !preg_match('/^\+?[0-9(). -]+$/D', $phone) ||
        strlen($phone_digits) < 7 ||
        strlen($phone_digits) > 15
    ) {
        $errors->add(
            'contact_phone',
            'Nomor telepon tidak valid.'
        );
    }

    $data['contact_phone'] = $phone;

    // Memvalidasi pesan.
    $message = sanitize_textarea_field(
        $get_string('message')
    );

    if ($type === 'enrollment' && $message === '') {
        $errors->add(
            'message',
            'Pesan wajib diisi.'
        );
    }

    if (fc_registration_text_length($message) > 2000) {
        $errors->add(
            'message',
            'Pesan maksimal 2000 karakter.'
        );
    }

    $data['message'] = $message;

    // Memvalidasi field khusus enrollment.
    if ($type === 'enrollment') {
        $training_id = filter_var(
            $get_string('training_id'),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $training = $training_id !== false
            ? get_post($training_id)
            : null;

        if (
            !$training ||
            $training->post_type !== 'training' ||
            $training->post_status !== 'publish' ||
            $training->post_password !== ''
        ) {
            $errors->add(
                'training_id',
                'Pelatihan yang dipilih tidak tersedia.'
            );
        } else {
            $data['training_id'] = $training->ID;

            // Judul pelatihan dari request tidak boleh dipercaya sebagai sumber kanonis.
            $data['training_title'] = sanitize_text_field(
                $training->post_title
            );
        }
    }

    // Memvalidasi field khusus pengajuan pelatihan.
    if ($type === 'training_request') {
        $participant_count = filter_var(
            $get_string('participant_count'),
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 10000,
                ],
            ]
        );

        if ($participant_count === false) {
            $errors->add(
                'participant_count',
                'Jumlah peserta harus antara 1 dan 10000.'
            );
        } else {
            $data['participant_count'] = $participant_count;
        }
    }

    if ($errors->has_errors()) {
        return $errors;
    }

    return $data;
}