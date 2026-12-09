<?php

/**
 * Plugin Name: Fresh Training Core
 * Description: Provides training data management and registration functionality for Fresh Consultant.
 * Version: 1.0.0
 * Author: Ade Rahmad
 * Author URI: https://github.com/aderahmad7
 * Requires at least: 6.7
 * Requires PHP: 8.2
 * Text Domain: fresh-training-core
 */

defined('ABSPATH') || exit;
require_once plugin_dir_path(__FILE__) . 'includes/post-types.php';
require_once plugin_dir_path(__FILE__) . 'includes/taxonomies.php';
require_once plugin_dir_path(__FILE__) . 'includes/meta-boxes.php';
require_once plugin_dir_path(__FILE__) . 'includes/admin.php';
require_once plugin_dir_path(__FILE__) . 'includes/demo-seeder.php';
require_once plugin_dir_path(__FILE__) . 'includes/demo-admin.php';
require_once plugin_dir_path(__FILE__) . 'includes/catalog-query.php';
require_once plugin_dir_path(__FILE__) . 'includes/registration-post-type.php';
require_once plugin_dir_path(__FILE__) . 'includes/registration-validation.php';
require_once plugin_dir_path(__FILE__) . 'includes/registration-service.php';
require_once plugin_dir_path(__FILE__) . 'includes/registration-handler.php';
require_once plugin_dir_path(__FILE__) . 'includes/registration-admin.php';
function fc_training_core_activate()
{

    fc_register_training_post_type();

    fc_register_training_taxonomies();

    flush_rewrite_rules();
}

register_activation_hook(
    __FILE__,
    'fc_training_core_activate'
);

function fc_training_core_deactivate()
{

    unregister_post_type('training');

    unregister_taxonomy('training_category');
    unregister_taxonomy('training_method');
    unregister_taxonomy('training_certification');
    unregister_taxonomy('training_location');

    flush_rewrite_rules();
}

register_deactivation_hook(
    __FILE__,
    'fc_training_core_deactivate'
);
