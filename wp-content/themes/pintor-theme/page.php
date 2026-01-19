<?php
/**
 * Plantilla para página individual
 * 
 * @package Pintor_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <?php
        while (have_posts()) {
            the_post();
            ?>
            <article <?php post_class(); ?>>
                <header class="page-header">
                    <h1 class="page-title"><?php the_title(); ?></h1>
                </header>

                <?php if (has_post_thumbnail()) { ?>
                    <div class="page-thumbnail">
                        <?php the_post_thumbnail('full'); ?>
                    </div>
                <?php } ?>

                <div class="page-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'pintor-theme'),
                        'after' => '</div>',
                    ));
                    ?>
                </div>
            </article>

            <?php
            // Comentarios
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
        }
        ?>
    </div>
</main>

<?php get_footer();
