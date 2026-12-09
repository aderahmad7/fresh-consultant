<?php

/**
 * Memuat style dan script theme melalui enqueue WordPress.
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

    if (is_post_type_archive('training') || is_singular('training')) {
        wp_enqueue_style(
            'fc-catalog',
            get_theme_file_uri('/assets/css/catalog.css'),
            ['fc-main'],
            $version
        );
    }

    if (is_singular('training')) {
        wp_enqueue_style(
            'fc-training-detail',
            get_theme_file_uri('/assets/css/training-detail.css'),
            ['fc-catalog'],
            $version
        );
    }

    if (is_page_template('page-registration.php') || is_page('registration')) {
        wp_enqueue_style(
            'fc-registration',
            get_theme_file_uri('/assets/css/registration.css'),
            ['fc-main'],
            $version
        );
    }

    wp_enqueue_script(
        'fc-main',
        get_theme_file_uri('/assets/js/main.js'),
        [],
        $version,
        true
    );

    if (
        is_singular('training')
        || is_page_template('page-registration.php')
        || is_page('registration')
    ) {
        wp_enqueue_script(
            'fc-registration',
            get_theme_file_uri('/assets/js/registration.js'),
            [],
            $version,
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'fc_enqueue_assets');
