<?php
/**
 * Plantilla de pie de página
 * 
 * @package Pintor_Theme
 */
?>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><?php bloginfo('name'); ?></h4>
                    <p><?php bloginfo('description'); ?></p>
                </div>

                <div class="footer-section">
                    <h4>Servicios</h4>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'fallback_cb' => 'wp_page_menu',
                        'depth' => 1,
                    ));
                    ?>
                </div>

                <div class="footer-section">
                    <h4>Contacto</h4>
                    <ul>
                        <li><a href="mailto:info@example.com">info@example.com</a></li>
                        <li><a href="tel:+123456789">+1 (234) 567-89</a></li>
                        <li>Tu Ubicación</li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Redes Sociales</h4>
                    <ul>
                        <li><a href="#" target="_blank">Facebook</a></li>
                        <li><a href="#" target="_blank">Instagram</a></li>
                        <li><a href="#" target="_blank">Pinterest</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
