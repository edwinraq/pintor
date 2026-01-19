<?php
/**
 * Plantilla para artículos individuales (Single Post)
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
            <article <?php post_class('post-single'); ?>>
                <header class="post-header">
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    <div class="post-meta">
                        <span class="post-date"><?php echo get_the_date(); ?></span>
                        <span class="post-author">Por <?php the_author_posts_link(); ?></span>
                        <span class="post-category"><?php the_category(', '); ?></span>
                    </div>
                </header>

                <?php if (has_post_thumbnail()) { ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('full'); ?>
                    </div>
                <?php } ?>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <footer class="post-footer">
                    <div class="post-tags">
                        <?php the_tags('Tags: ', ', '); ?>
                    </div>
                    <div class="post-navigation">
                        <?php
                        the_post_navigation(array(
                            'prev_text' => '← %title',
                            'next_text' => '%title →',
                        ));
                        ?>
                    </div>
                </footer>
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
