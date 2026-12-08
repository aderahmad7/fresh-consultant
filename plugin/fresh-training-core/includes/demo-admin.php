<?php
/**
 * Administrator interface for the optional demo data import.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_register_demo_admin_page()
{
    add_management_page(
        'Fresh Consultant Demo Data',
        'Fresh Consultant Demo Data',
        'manage_options',
        'fc-demo-data',
        'fc_render_demo_admin_page'
    );
}
add_action('admin_menu', 'fc_register_demo_admin_page');

function fc_render_demo_admin_page()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to access this page.', 'fresh-training-core'));
    }
    $dataset = fc_demo_dataset();
    $counts = ['sertifikasi' => 0, 'nonsertifikasi' => 0];
    foreach ($dataset as $row) {
        $status = $row['terms']['training_certification']['slug'] ?? '';
        if (isset($counts[$status])) {
            $counts[$status]++;
        }
    }
    $notice_key = 'fc_demo_result_' . get_current_user_id();
    $result = get_transient($notice_key);
    if ($result !== false) {
        delete_transient($notice_key);
    }
    ?>
    <div class="wrap">
        <h1>Fresh Consultant Demo Data</h1>
        <p>Impor data pelatihan contoh untuk menguji katalog, pencarian, filter, dan pagination. Data ini hanya dummy, bukan jadwal atau informasi sertifikasi resmi.</p>
        <p><?php echo esc_html(sprintf('Dataset: %d pelatihan (%d Sertifikasi, %d Nonsertifikasi).', count($dataset), $counts['sertifikasi'], $counts['nonsertifikasi'])); ?></p>

        <?php if (is_array($result)) : ?>
            <div class="notice <?php echo esc_attr($result['failed'] > 0 ? 'notice-error' : 'notice-success'); ?>" role="status">
                <p><?php echo esc_html(sprintf('Hasil impor: %d dibuat, %d dilewati, %d gagal.', $result['created'], $result['skipped'], $result['failed'])); ?></p>
                <?php if (!empty($result['errors'])) : ?>
                    <ul>
                        <?php foreach ($result['errors'] as $message) : ?>
                            <li><?php echo esc_html($message); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="fc_import_demo_data">
            <?php wp_nonce_field('fc_import_demo_data'); ?>
            <?php submit_button('Import Demo Data'); ?>
        </form>
        <p>Impor ulang akan melewati data demo yang sudah lengkap. Data manual dan perubahan pada data demo yang sudah ada tidak ditimpa.</p>
    </div>
    <?php
}

function fc_handle_demo_admin_import()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You do not have permission to import demo data.', 'fresh-training-core'), '', ['response' => 403]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_die(esc_html__('Import demo data hanya menerima POST.', 'fresh-training-core'), '', ['response' => 405]);
    }
    check_admin_referer('fc_import_demo_data');
    $result = fc_import_demo_trainings();
    set_transient('fc_demo_result_' . get_current_user_id(), $result, MINUTE_IN_SECONDS * 5);
    wp_safe_redirect(admin_url('tools.php?page=fc-demo-data'));
    exit;
}
add_action('admin_post_fc_import_demo_data', 'fc_handle_demo_admin_import');
