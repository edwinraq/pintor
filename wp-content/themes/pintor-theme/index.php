<?php
/**
 * Plantilla principal del tema Pintor
 */

if ( is_front_page() && ! is_home() ) {
    get_template_part( 'front-page' );
} else {
    get_header(); ?>
    <main id="main" class="site-main">
        <div class="container">
            <?php
            if ( have_posts() ) {
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article <?php post_class( 'post' ); ?>>
                        <h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="post-meta"><?php echo get_the_date(); ?> | <?php the_author_posts_link(); ?></div>
                        <?php the_excerpt(); ?>
                    </article>
                    <?php
                }
            }
            ?>
        </div>
    </main>
    <?php get_footer();
}
