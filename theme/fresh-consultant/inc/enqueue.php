<?php

/**
 * Enqueue theme styles and scripts.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

function fc_enqueue_assets()
{

    $version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'fc-main',
        get_theme_file_uri('/assets/css/main.css'),
        [],
        $version
    );

    wp_enqueue_script(
        'fc-main',
        get_theme_file_uri('/assets/js/main.js'),
        [],
        $version,
        true
    );
}

add_action('wp_enqueue_scripts', 'fc_enqueue_assets');
