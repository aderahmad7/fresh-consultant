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
    <meta charset="<?php bloginfo('charset'); ?>">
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

                        <?php bloginfo('name'); ?>

                    </a>

                <?php endif; ?>

            </div>

            <nav class="site-navigation"
                aria-label="Navigasi utama">

                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'primary-menu',
                    'fallback_cb'    => false
                ]);
                ?>

            </nav>

        </div>
    </header>