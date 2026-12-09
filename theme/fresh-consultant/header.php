<?php

/**
 * The header template.
 *
 * @package Fresh_Consultant
 */

defined('ABSPATH') || exit;
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php echo esc_attr(get_bloginfo('charset')); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="site-header__container">

            <div class="site-branding">

                <?php if (has_custom_logo()) : ?>

                    <?php the_custom_logo(); ?>

                <?php else : ?>

                    <a href="<?php echo esc_url(home_url('/')); ?>"
                        class="site-logo">

                        <?php echo esc_html(get_bloginfo('name')); ?>

                    </a>

                <?php endif; ?>

            </div>

            <button class="site-navigation__toggle" type="button" aria-label="Buka navigasi" aria-controls="site-primary-navigation" aria-expanded="false">
                <span class="site-navigation__toggle-lines" aria-hidden="true"></span>
            </button>

            <nav id="site-primary-navigation" class="site-navigation"
                aria-label="Navigasi utama">

                <?php if (has_nav_menu('primary')) : ?>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'primary-menu',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ]);
                    ?>
                <?php else : ?>
                    <ul class="primary-menu">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>" <?php echo is_front_page() ? 'aria-current="page"' : ''; ?>>Beranda</a></li>
                        <?php $training_archive_url = post_type_exists('training') ? get_post_type_archive_link('training') : false; ?>
                        <?php if ($training_archive_url) : ?>
                            <li><a href="<?php echo esc_url($training_archive_url); ?>" <?php echo is_post_type_archive('training') ? 'aria-current="page"' : ''; ?>>Pelatihan</a></li>
                        <?php endif; ?>
                        <?php
                        $request_page = get_page_by_path('registration', OBJECT, 'page');
                        $request_url = $request_page && $request_page->post_status === 'publish' && is_post_publicly_viewable($request_page) && empty($request_page->post_password)
                            ? get_permalink($request_page->ID)
                            : false;
                        ?>
                        <?php if ($request_url) : ?>
                            <li><a href="<?php echo esc_url($request_url); ?>" <?php echo is_page($request_page->ID) ? 'aria-current="page"' : ''; ?>>Ajukan Pelatihan</a></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>

            </nav>

        </div>
    </header>
