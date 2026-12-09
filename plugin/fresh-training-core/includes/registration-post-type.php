<?php

/**
 * Post type privat untuk data pendaftaran.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_register_registration_post_type(): void
{
    $labels = [
        'name'               => 'Pendaftaran',
        'singular_name'      => 'Pendaftaran',
        'menu_name'          => 'Pendaftaran',
        'all_items'          => 'Semua Pendaftaran',
        'edit_item'          => 'Detail Pendaftaran',
        'search_items'       => 'Cari Pendaftaran',
        'not_found'          => 'Belum ada pendaftaran.',
        'not_found_in_trash' => 'Tidak ada pendaftaran di Trash.',
    ];

    $capabilities = [
        'read'                   => 'manage_options',
        'edit_posts'             => 'manage_options',
        'edit_others_posts'      => 'manage_options',
        'edit_private_posts'     => 'manage_options',
        'edit_published_posts'   => 'manage_options',
        'publish_posts'          => 'manage_options',
        'read_private_posts'     => 'manage_options',
        'delete_posts'           => 'manage_options',
        'delete_others_posts'    => 'manage_options',
        'delete_private_posts'   => 'manage_options',
        'delete_published_posts' => 'manage_options',
        'create_posts'           => 'do_not_allow',
    ];

    register_post_type('fc_registration', [
        'labels'              => $labels,
        'public'              => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_admin_bar'   => false,
        'show_in_nav_menus'   => false,
        'show_in_rest'        => false,
        'has_archive'         => false,
        'rewrite'             => false,
        'query_var'           => false,
        'hierarchical'        => false,
        'can_export'          => false,
        'menu_icon'           => 'dashicons-clipboard',
        'supports'            => false,
        'capability_type'     => [
            'fc_registration',
            'fc_registrations',
        ],
        'capabilities'        => $capabilities,
        'map_meta_cap'        => true,
    ]);
}

add_action('init', 'fc_register_registration_post_type');
