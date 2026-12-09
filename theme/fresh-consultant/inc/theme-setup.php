<?php

/**
 * Konfigurasi theme dan fitur yang didukung.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;

function fc_theme_setup()
{

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo');

    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ]);

    register_nav_menus([
        'primary' => 'Primary Navigation',
        'footer'  => 'Footer Navigation'
    ]);
}

add_action('after_setup_theme', 'fc_theme_setup');
