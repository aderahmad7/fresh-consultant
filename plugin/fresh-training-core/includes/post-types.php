<?php

/**
 * Mendaftarkan Custom Post Type.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_register_training_post_type()
{

    $labels = [
        'name'               => 'Pelatihan',
        'singular_name'      => 'Pelatihan',
        'menu_name'          => 'Pelatihan',
        'add_new'            => 'Tambah Baru',
        'add_new_item'       => 'Tambah Pelatihan',
        'edit_item'          => 'Edit Pelatihan',
        'new_item'           => 'Pelatihan Baru',
        'view_item'          => 'Lihat Pelatihan',
        'all_items'          => 'Semua Pelatihan',
        'search_items'       => 'Cari Pelatihan',
        'not_found'          => 'Pelatihan tidak ditemukan',
        'not_found_in_trash' => 'Tidak ada pelatihan di tempat sampah',
    ];

    $args = [
        'labels'       => $labels,
        'public'       => true,
        'show_ui'      => true,
        'show_in_menu' => true,
        'show_in_rest' => true,

        'has_archive'  => true,

        'rewrite'      => [
            'slug'       => 'pelatihan',
            'with_front' => false,
        ],

        'menu_icon'    => 'dashicons-welcome-learn-more',

        'supports'     => [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
        ],
    ];

    register_post_type('training', $args);
}

add_action('init', 'fc_register_training_post_type');
