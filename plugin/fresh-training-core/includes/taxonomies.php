<?php

/**
 * Mendaftarkan taxonomy pelatihan.
 *
 * @package Fresh_Training_Core
 */

defined('ABSPATH') || exit;

function fc_register_training_taxonomies()
{

    $taxonomies = [
        'training_category'      => 'Kategori',
        'training_method'        => 'Metode',
        'training_certification' => 'Sertifikasi',
        'training_location'      => 'Lokasi',
    ];

    foreach ($taxonomies as $taxonomy => $label) {

        $labels = [
            'name'          => $label,
            'singular_name' => $label,
            'search_items'  => 'Cari ' . $label,
            'all_items'     => 'Semua ' . $label,
            'edit_item'     => 'Edit ' . $label,
            'update_item'   => 'Perbarui ' . $label,
            'add_new_item'  => 'Tambah ' . $label,
            'new_item_name' => 'Nama ' . $label . ' Baru',
            'menu_name'     => $label,
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => false,
            'hierarchical'       => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'show_admin_column'  => true,
            'show_in_nav_menus'  => false,
            'rewrite'            => false,
            'query_var'          => false,
        ];

        if ($taxonomy === 'training_certification') {
            $args['show_in_quick_edit'] = false;
        }
        
        register_taxonomy(
            $taxonomy,
            ['training'],
            $args
        );
    }
}

add_action('init', 'fc_register_training_taxonomies', 11);
