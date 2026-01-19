<?php
/**
 * Plantilla para el archivo de portafolio
 * 
 * @package Pintor_Theme
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container">
        <header class="archive-header">
            <h1 class="archive-title">Nuestro Portafolio</h1>
            <p class="archive-description">
                Descubre nuestros proyectos más destacados realizados con pasión y dedicación.
            </p>
        </header>

        <?php
        if (have_posts()) {
            ?>
            <div class="gallery">
                <?php
                while (have_posts()) {
                    the_post();
                    ?>
                    <article <?php post_class('gallery-item'); ?>>
                        <a href="<?php the_permalink(); ?>">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('galeria-grande');
                            } else {
                                echo '<img src="https://via.placeholder.com/600x400" alt="' . get_the_title() . '">';
                            }
                            ?>
                        </a>
                        <div class="gallery-info">
                            <h3><?php the_title(); ?></h3>
                            <div class="gallery-meta">
                                <?php
                                $tecnicas = get_the_terms(get_the_ID(), 'tecnica');
                                if ($tecnicas && !is_wp_error($tecnicas)) {
                                    echo 'Técnica: ';
                                    foreach ($tecnicas as $tecnica) {
                                        echo '<span class="badge">' . $tecnica->name . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </article>
                    <?php
                }
                ?>
            </div>
            <?php
            the_posts_pagination();
        } else {
            echo '<p>No hay proyectos en el portafolio aún.</p>';
        }
        ?>
    </div>
</main>

<?php get_footer();
