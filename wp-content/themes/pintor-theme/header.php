<?php
/**
 * Plantilla de encabezado
 * 
 * @package Pintor_Theme
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="site-branding">
                    <?php 
                    if (has_custom_logo()) {
                        the_custom_logo();
                    }
                    ?>
                    <div class="site-info">
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php bloginfo('name'); ?>
                            </a>
                        </h1>
                        <p class="site-tagline">
                            <?php bloginfo('description'); ?>
                        </p>
                    </div>
                </div>

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'main-nav',
                    'container' => 'nav',
                    'container_class' => 'primary-navigation',
                    'fallback_cb' => 'wp_page_menu',
                ));
                ?>
            </div>
        </div>
    </header>
