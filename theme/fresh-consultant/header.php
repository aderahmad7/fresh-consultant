<?php

/**
 * Template header situs.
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

                <?php
                $theme_logo = '/assets/images/fresh-consultant-logo-white.webp';
                $has_theme_logo = is_file(get_theme_file_path($theme_logo));
                $use_custom_logo = has_custom_logo();
                ?>

                <?php if ($use_custom_logo) : ?>

                    <?php the_custom_logo(); ?>

                <?php else : ?>

                    <a href="<?php echo esc_url(home_url('/')); ?>"
                        class="site-logo">

                        <?php if ($has_theme_logo) : ?>
                            <img class="site-header__logo-image" src="<?php echo esc_url(get_theme_file_uri($theme_logo)); ?>" width="910" height="490" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                        <?php else : ?>
                            <?php echo esc_html(get_bloginfo('name')); ?>
                        <?php endif; ?>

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
                    $training_archive_url = post_type_exists('training') ? get_post_type_archive_link('training') : false;
                    $home_link = home_url('/');
                    $on_catalog = is_post_type_archive('training');
                    $adjust_primary_menu = static function ($items, $args) use ($training_archive_url, $home_link, $on_catalog) {
                        if ($args->theme_location !== 'primary') {
                            return $items;
                        }

                        foreach ($items as $index => $item) {
                            $label = trim(wp_strip_all_tags($item->title));
                            if (!$training_archive_url && (
                                ($item->type === 'post_type_archive' && $item->object === 'training')
                                || ($item->type === 'post_type' && $item->object === 'training')
                                || $label === 'Pelatihan'
                            )) {
                                unset($items[$index]);
                                continue;
                            }
                            $item_url = untrailingslashit(explode('#', (string) $item->url, 2)[0]);
                            $is_home = $label === 'Beranda' && $item_url === untrailingslashit($home_link);
                            $is_training = $training_archive_url && (
                                ($item->type === 'post_type_archive' && $item->object === 'training')
                                || ($label === 'Pelatihan' && $item_url === untrailingslashit($training_archive_url))
                            );

                            if ($is_home && $on_catalog) {
                                $item->url = '#catalog-top';
                                $item->current = false;
                                $item->classes = array_values(array_filter((array) $item->classes, static function ($class) {
                                    return !preg_match('/^current[-_]/', (string) $class);
                                }));
                            } elseif ($is_training) {
                                $item->url = $on_catalog ? '#daftar-pelatihan' : $training_archive_url . '#daftar-pelatihan';
                                if ($on_catalog) {
                                    $item->current = true;
                                    if (!in_array('current-menu-item', (array) $item->classes, true)) {
                                        $item->classes[] = 'current-menu-item';
                                    }
                                }
                            }
                        }

                        return array_values($items);
                    };
                    add_filter('wp_nav_menu_objects', $adjust_primary_menu, 10, 2);
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'primary-menu',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ]);
                    remove_filter('wp_nav_menu_objects', $adjust_primary_menu, 10);
                    ?>
                <?php else : ?>
                    <ul class="primary-menu">
                        <li><a href="<?php echo esc_url(is_post_type_archive('training') ? '#catalog-top' : home_url('/')); ?>" <?php echo is_front_page() ? 'aria-current="page"' : ''; ?>>Beranda</a></li>
                        <?php $training_archive_url = post_type_exists('training') ? get_post_type_archive_link('training') : false; ?>
                        <?php if ($training_archive_url) : ?>
                            <li><a href="<?php echo esc_url(is_post_type_archive('training') ? '#daftar-pelatihan' : $training_archive_url . '#daftar-pelatihan'); ?>" <?php echo is_post_type_archive('training') ? 'aria-current="page"' : ''; ?>>Pelatihan</a></li>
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
