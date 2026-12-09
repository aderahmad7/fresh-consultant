<?php

/**
 * Pengelolaan data pendaftaran melalui WordPress Admin.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

/**
 * Mengambil nilai metadata pendaftaran.
 */
function fc_registration_get_value(
    int $post_id,
    string $key
): string {
    $value = get_post_meta($post_id, $key, true);

    return is_scalar($value) && (string) $value !== ''
        ? (string) $value
        : '—';
}

/**
 * Menampilkan label jenis pendaftaran.
 */
function fc_registration_type_label(string $type): string
{
    $labels = [
        'enrollment'       => 'Pendaftaran Pelatihan',
        'training_request' => 'Pengajuan Pelatihan',
    ];

    return $labels[$type] ?? 'Tidak diketahui';
}

/**
 * Mengatur kolom daftar pendaftaran.
 */
function fc_registration_admin_columns(
    array $columns
): array {
    return [
        'cb'                 => $columns['cb'],
        'title'              => 'Detail Pendaftaran',
        'registration_type'  => 'Jenis Pendaftaran',
        'training_title'     => 'Judul Pelatihan',
        'company_name'       => 'Perusahaan',
        'contact_name'       => 'Nama Peserta / PIC',
        'participant_count'  => 'Jumlah Peserta',
        'date'               => 'Tanggal',
    ];
}

add_filter(
    'manage_fc_registration_posts_columns',
    'fc_registration_admin_columns'
);

/**
 * Menampilkan isi kolom metadata pendaftaran.
 */
function fc_registration_admin_column_content(
    string $column,
    int $post_id
): void {
    if (!current_user_can('read_post', $post_id)) {
        return;
    }

    switch ($column) {
        case 'registration_type':
            echo esc_html(
                fc_registration_type_label(
                    fc_registration_get_value(
                        $post_id,
                        'registration_type'
                    )
                )
            );
            break;

        case 'training_title':
        case 'company_name':
        case 'contact_name':
        case 'participant_count':
            echo esc_html(
                fc_registration_get_value(
                    $post_id,
                    $column
                )
            );
            break;
    }
}

add_action(
    'manage_fc_registration_posts_custom_column',
    'fc_registration_admin_column_content',
    10,
    2
);

/**
 * Menyiapkan tampilan detail pendaftaran.
 */
function fc_registration_admin_meta_boxes(): void
{
    // Hilangkan komponen editor yang tidak diperlukan.
    remove_meta_box(
        'submitdiv',
        'fc_registration',
        'side'
    );

    remove_meta_box(
        'slugdiv',
        'fc_registration',
        'normal'
    );

    remove_meta_box(
        'postcustom',
        'fc_registration',
        'normal'
    );

    add_meta_box(
        'fc_registration_details',
        'Informasi Pendaftaran',
        'fc_render_registration_details',
        'fc_registration',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes_fc_registration',
    'fc_registration_admin_meta_boxes',
    99
);

/**
 * Menampilkan detail pendaftaran dalam mode read-only.
 */
function fc_render_registration_details(
    WP_Post $post
): void {
    if (!current_user_can('read_post', $post->ID)) {
        return;
    }

    $type = fc_registration_get_value(
        $post->ID,
        'registration_type'
    );

    $fields = [
        'ID Pendaftaran' => (string) $post->ID,

        'Jenis Pendaftaran' =>
        fc_registration_type_label($type),

        'Judul Pelatihan' =>
        fc_registration_get_value(
            $post->ID,
            'training_title'
        ),
    ];

    if ($type === 'enrollment') {
        $fields['ID Pelatihan'] =
            fc_registration_get_value(
                $post->ID,
                'training_id'
            );
    }

    if ($type === 'training_request') {
        $fields['Jumlah Peserta'] =
            fc_registration_get_value(
                $post->ID,
                'participant_count'
            );
    }

    $fields['Nama Perusahaan'] =
        fc_registration_get_value(
            $post->ID,
            'company_name'
        );

    $fields['Nama Lengkap'] =
        fc_registration_get_value(
            $post->ID,
            'contact_name'
        );

    $fields['Email'] =
        fc_registration_get_value(
            $post->ID,
            'contact_email'
        );

    $fields['Nomor Telepon'] =
        fc_registration_get_value(
            $post->ID,
            'contact_phone'
        );

    $fields['Pesan'] =
        fc_registration_get_value(
            $post->ID,
            'message'
        );

    $fields['Tanggal Pengiriman'] =
        get_the_date('d/m/Y', $post)
        . ' '
        . get_the_time('H:i', $post);

    $fields['Status Record'] =
        $post->post_status;

?>
    <p>
        Data berikut merupakan informasi yang
        dikirimkan melalui formulir pelatihan.
    </p>

    <table class="form-table" role="presentation">
        <tbody>
            <?php foreach ($fields as $label => $value) : ?>
                <tr>
                    <th scope="row">
                        <?php echo esc_html($label); ?>
                    </th>

                    <td style="overflow-wrap: anywhere;">
                        <?php
                        echo nl2br(
                            esc_html($value)
                        );
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>
        <a
            class="button"
            href="<?php echo esc_url(
                        admin_url(
                            'edit.php?post_type=fc_registration'
                        )
                    ); ?>">
            Kembali ke Daftar Pendaftaran
        </a>
    </p>
<?php
}

/**
 * Menyesuaikan tindakan pada daftar pendaftaran.
 */
function fc_registration_row_actions(
    array $actions,
    WP_Post $post
): array {
    if ($post->post_type !== 'fc_registration') {
        return $actions;
    }

    // Pendaftaran tidak menyediakan Quick Edit.
    unset($actions['inline hide-if-no-js']);

    if (isset($actions['edit'])) {
        $url = get_edit_post_link(
            $post->ID,
            'raw'
        );

        if ($url) {
            $actions['edit'] = sprintf(
                '<a href="%s">Lihat Detail</a>',
                esc_url($url)
            );
        }
    }

    return $actions;
}

add_filter(
    'post_row_actions',
    'fc_registration_row_actions',
    10,
    2
);

/**
 * Menghapus opsi Bulk Edit.
 */
function fc_registration_bulk_actions(
    array $actions
): array {
    unset($actions['edit']);

    return $actions;
}

add_filter(
    'bulk_actions-edit-fc_registration',
    'fc_registration_bulk_actions'
);

/**
 * Menolak perubahan melalui editor standar WordPress.
 */
function fc_registration_block_editor_update(): void
{
    $action = fc_registration_request_string(
        $_POST,
        'action'
    );

    if ($action !== 'editpost') {
        return;
    }

    $post_id = filter_var(
        fc_registration_request_string(
            $_POST,
            'post_ID'
        ),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (
        $post_id !== false &&
        get_post_type($post_id) === 'fc_registration'
    ) {
        wp_die(
            'Data pendaftaran hanya dapat dibaca.',
            'Forbidden',
            ['response' => 403]
        );
    }
}

add_action(
    'load-post.php',
    'fc_registration_block_editor_update'
);

/**
 * Menolak Quick Edit untuk record pendaftaran.
 */
function fc_registration_block_quick_edit(): void
{
    $post_id = filter_var(
        fc_registration_request_string(
            $_POST,
            'post_ID'
        ),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (
        $post_id !== false &&
        get_post_type($post_id) === 'fc_registration'
    ) {
        wp_die(
            'Data pendaftaran hanya dapat dibaca.',
            'Forbidden',
            ['response' => 403]
        );
    }
}

add_action(
    'wp_ajax_inline-save',
    'fc_registration_block_quick_edit',
    0
);

/**
 * Menjaga tipe dan status record pendaftaran.
 */
function fc_registration_protect_post_data(
    array $data,
    array $postarr
): array {
    $post_id = (int) ($postarr['ID'] ?? 0);

    $existing = $post_id > 0
        ? get_post($post_id)
        : null;

    $is_registration =
        ($data['post_type'] ?? '') === 'fc_registration'
        || (
            $existing &&
            $existing->post_type === 'fc_registration'
        );

    if (!$is_registration) {
        return $data;
    }

    $data['post_type'] = 'fc_registration';

    // Trash tetap diperbolehkan.
    if ($data['post_status'] !== 'trash') {
        $data['post_status'] = 'private';
    }

    // Pertahankan judul dan isi record yang sudah ada.
    if (
        $existing &&
        $existing->post_type === 'fc_registration'
    ) {
        $data['post_title'] =
            wp_slash($existing->post_title);

        $data['post_content'] =
            wp_slash($existing->post_content);
    }

    return $data;
}

add_filter(
    'wp_insert_post_data',
    'fc_registration_protect_post_data',
    10,
    2
);

