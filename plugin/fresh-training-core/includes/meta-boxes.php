<?php

/**
 * Pengelolaan metadata pelatihan.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_register_training_meta_boxes()
{
    add_meta_box(
        'fc_training_details',
        'Informasi Pelatihan',
        'fc_render_training_meta_box',
        'training',
        'normal',
        'high'
    );
}

add_action(
    'add_meta_boxes_training',
    'fc_register_training_meta_boxes'
);

function fc_get_training_meta_fields()
{
    return [
        'training_start_date' => [
            'label' => 'Tanggal Mulai',
            'type'  => 'date',
        ],
        'training_end_date' => [
            'label' => 'Tanggal Selesai',
            'type'  => 'date',
        ],
        'training_certificate' => [
            'label' => 'Informasi Sertifikat',
            'type'  => 'text',
        ],
        'training_curriculum' => [
            'label' => 'Kurikulum',
            'type'  => 'textarea',
        ],
        'training_requirements' => [
            'label' => 'Persyaratan',
            'type'  => 'textarea',
        ],
        'training_facilities' => [
            'label' => 'Fasilitas',
            'type'  => 'textarea',
        ],
        'training_learning_methods' => [
            'label' => 'Metode Pembelajaran',
            'type'  => 'textarea',
        ],
        'training_schedules' => [
            'label' => 'Jadwal Pelatihan',
            'type'  => 'textarea',
        ],
    ];
}

function fc_render_training_meta_box($post)
{
    wp_nonce_field(
        'fc_save_training_meta',
        'fc_training_meta_nonce'
    );

    $fields = fc_get_training_meta_fields();

    foreach ($fields as $key => $field) {

        $value = get_post_meta(
            $post->ID,
            $key,
            true
        );
?>

        <p>
            <label for="<?php echo esc_attr($key); ?>">
                <strong>
                    <?php echo esc_html($field['label']); ?>
                </strong>
            </label>

            <br>

            <?php if ($field['type'] === 'textarea') : ?>

                <textarea
                    id="<?php echo esc_attr($key); ?>"
                    name="<?php echo esc_attr($key); ?>"
                    rows="5"
                    class="large-text"><?php echo esc_textarea($value); ?></textarea>

            <?php else : ?>

                <input
                    type="<?php echo esc_attr($field['type']); ?>"
                    id="<?php echo esc_attr($key); ?>"
                    name="<?php echo esc_attr($key); ?>"
                    value="<?php echo esc_attr($value); ?>"
                    class="regular-text">

            <?php endif; ?>
            <?php if ($key === 'training_end_date') : ?>

                <span class="description">
                    Tanggal selesai tidak boleh mendahului
                    tanggal mulai. Jika tidak valid, nilai
                    tanggal sebelumnya akan dipertahankan.
                </span>

            <?php endif; ?>
        </p>

<?php
    }
}

function fc_is_valid_training_date($value)
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return false;
    }

    $parts = explode('-', $value);

    return checkdate(
        (int) $parts[1],
        (int) $parts[2],
        (int) $parts[0]
    );
}

function fc_save_training_meta($post_id)
{
    // 1. Lewati autosave dan revision.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
        return;
    }

    // 2. Verifikasi nonce.
    if (
        !isset($_POST['fc_training_meta_nonce']) ||
        !is_string($_POST['fc_training_meta_nonce'])
    ) {
        return;
    }

    $nonce = sanitize_text_field(
        wp_unslash($_POST['fc_training_meta_nonce'])
    );

    if (!wp_verify_nonce($nonce, 'fc_save_training_meta')) {
        return;
    }

    // 3. Periksa izin pengguna.
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // 4. Kumpulkan dan sanitasi nilai yang dikirim.
    $fields = fc_get_training_meta_fields();
    $values = [];

    foreach ($fields as $key => $field) {

        if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
            continue;
        }

        $value = wp_unslash($_POST[$key]);

        if ($field['type'] === 'textarea') {
            $value = sanitize_textarea_field($value);
        } elseif ($field['type'] === 'date') {
            $value = trim($value);
        } else {
            $value = sanitize_text_field($value);
        }

        $values[$key] = $value;
    }

    // 5. Validasi tanggal mulai dan selesai sebagai pasangan.
    $start_date = $values['training_start_date'] ?? '';
    $end_date = $values['training_end_date'] ?? '';

    $dates_valid =
        isset($values['training_start_date'], $values['training_end_date']) &&
        ($start_date === '' || fc_is_valid_training_date($start_date)) &&
        ($end_date === '' || fc_is_valid_training_date($end_date)) &&
        ($start_date === '' || $end_date === '' || $start_date <= $end_date);

    if (!$dates_valid) {
        unset(
            $values['training_start_date'],
            $values['training_end_date']
        );
        fc_training_admin_notice($post_id, 'Tanggal tidak valid atau tanggal selesai mendahului tanggal mulai. Nilai tanggal sebelumnya dipertahankan.');
    }

    if (isset($values['training_schedules']) && $values['training_schedules'] !== '') {
        $schedule_valid = true;
        foreach (preg_split('/\r\n|\r|\n/', $values['training_schedules']) as $line) {
            if (trim($line) === '') {
                continue;
            }
            $cells = array_map('trim', explode('|', $line));
            if (count($cells) !== 3 || in_array('', $cells, true)) {
                $schedule_valid = false;
                break;
            }
        }
        if (!$schedule_valid) {
            unset($values['training_schedules']);
            fc_training_admin_notice($post_id, 'Jadwal tidak disimpan. Gunakan satu baris per jadwal dengan format: Tanggal | Tempat | Lokasi. Nilai sebelumnya dipertahankan.');
        }
    }

    // 6. Simpan metadata yang telah divalidasi.
    foreach ($values as $key => $value) {

        if ($value === '') {
            delete_post_meta($post_id, $key);
        } else {
            update_post_meta(
                $post_id,
                $key,
                wp_slash($value)
            );
        }
    }
}

add_action(
    'save_post_training',
    'fc_save_training_meta'
);
