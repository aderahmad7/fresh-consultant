<?php

/**
 * Theme functions and definitions.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

require_once get_theme_file_path('/inc/theme-setup.php');

require_once get_theme_file_path('/inc/enqueue.php');

function fc_show_training_dependency_notice(): void
{
    if (!current_user_can('manage_options') || (post_type_exists('training') && function_exists('fc_import_demo_trainings'))) {
        return;
    }
    echo '<div class="notice notice-warning"><p>' . esc_html__('Fresh Training Core perlu diaktifkan agar katalog dan formulir pendaftaran Fresh Consultant berfungsi.', 'fresh-consultant') . '</p></div>';
}
add_action('admin_notices', 'fc_show_training_dependency_notice');
