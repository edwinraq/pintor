<?php
/**
 * Pintor Theme Functions
 * 
 * @package Pintor_Theme
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuración inicial del tema
 */
function pintor_theme_setup() {
    // Soporte para el título del sitio
    add_theme_support('title-tag');
    
    // Soporte para imagen destacada
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(300, 300, true);
    add_image_size('galeria-grande', 600, 400, true);
    
    // Soporte para logos personalizados
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ));
    
    // Menús registrados
    register_nav_menus(array(
        'primary' => esc_html__('Menú Principal', 'pintor-theme'),
        'footer' => esc_html__('Menú Footer', 'pintor-theme'),
    ));
    
    // Soporte para formatos de post
    add_theme_support('post-formats', array('gallery', 'image'));
}
add_action('after_setup_theme', 'pintor_theme_setup');

/**
 * Cargar estilos y scripts
 */
function pintor_theme_scripts() {
    // Bootstrap CSS
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css');
    
    // Estilos del tema
    wp_enqueue_style('pintor-style', get_stylesheet_uri(), array('bootstrap'), '1.0.0');
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
    
    // Scripts personalizados
    wp_enqueue_script('pintor-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Bootstrap JS
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js', array(), '5.1.3', true);
}
add_action('wp_enqueue_scripts', 'pintor_theme_scripts');

/**
 * Registrar tipos de post personalizados
 */
function pintor_register_cpt() {
    // Portfolio
    register_post_type('portfolio', array(
        'labels' => array(
            'name' => 'Portafolio',
            'singular_name' => 'Proyecto',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-format-gallery',
        'rewrite' => array('slug' => 'portfolio'),
    ));
    
    // Servicios
    register_post_type('servicios', array(
        'labels' => array(
            'name' => 'Servicios',
            'singular_name' => 'Servicio',
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-briefcase',
        'rewrite' => array('slug' => 'servicios'),
    ));
}
add_action('init', 'pintor_register_cpt');

/**
 * Registrar taxonomías personalizadas
 */
function pintor_register_taxonomies() {
    // Técnicas de pintura
    register_taxonomy('tecnica', 'portfolio', array(
        'label' => 'Técnicas',
        'rewrite' => array('slug' => 'tecnica'),
        'hierarchical' => true,
    ));
    
    // Categorías de trabajos
    register_taxonomy('tipo_trabajo', 'portfolio', array(
        'label' => 'Tipo de Trabajo',
        'rewrite' => array('slug' => 'tipo-trabajo'),
        'hierarchical' => true,
    ));
}
add_action('init', 'pintor_register_taxonomies');

/**
 * Sidebar / Widgets
 */
function pintor_widgets_init() {
    register_sidebar(array(
        'name' => 'Sidebar Principal',
        'id' => 'primary-sidebar',
        'description' => 'Widget area en la barra lateral principal',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => 'Footer Widget Area',
        'id' => 'footer-widgets',
        'description' => 'Widgets en el footer',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'pintor_widgets_init');

/**
 * Funciones de utilidad personalizadas
 */

// Obtener el logo personalizado
function pintor_get_logo() {
    if (function_exists('the_custom_logo')) {
        return get_custom_logo();
    }
    return '';
}

// Mostrar la descripción del sitio
function pintor_site_description() {
    return get_bloginfo('description');
}

// Verificar si hay imagen destacada
function pintor_has_post_thumbnail() {
    return has_post_thumbnail() ? 'has-thumbnail' : '';
}
