<?php

/**
 * Template untuk menampilkan halaman WordPress.
 *
 * @package Fresh_Consultant
 */
defined('ABSPATH') || exit;
get_header();
?>
<main class="site-main">
    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <p>No content found.</p>

    <?php endif; ?>
</main>

<?php get_footer(); ?>