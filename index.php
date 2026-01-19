<?php
require( dirname( __FILE__ ) . '/wp-load.php' );

$imagenes_arte = array(
    '/pintor/imagenes/Cas1.png',
    '/pintor/imagenes/casa2.png',
    '/pintor/imagenes/casa3.png',
    '/pintor/imagenes/casa4.png',
    '/pintor/imagenes/casa6.png',
    '/pintor/imagenes/casaq5.png',
);
shuffle($imagenes_arte);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?> - <?php bloginfo( 'description' ); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; }
        .header { background: #2c3e50; color: white; padding: 20px 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 14px; }
        .hero { background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 100px 0; text-align: center; }
        .hero h1 { font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 18px; margin-bottom: 30px; opacity: 0.9; }
        .btn { display: inline-block; background: #e74c3c; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .btn:hover { background: #c0392b; }
        .content { padding: 60px 0; }
        .section-title { text-align: center; font-size: 36px; margin-bottom: 40px; color: #2c3e50; }
        .services { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin: 40px 0; }
        .service-card { background: #f8f9fa; padding: 30px; border-radius: 5px; text-align: center; border-top: 4px solid #e74c3c; }
        .service-card h3 { font-size: 20px; margin-bottom: 15px; color: #2c3e50; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 40px 0; }
        .gallery-item { height: 250px; border-radius: 5px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); background: #e0e0e0; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; display: block; }
        .gallery-item:hover img { transform: scale(1.05); }
        .testimonials { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin: 40px 0; }
        .testimonial { background: #f8f9fa; padding: 20px; border-radius: 5px; border-left: 4px solid #e74c3c; }
        .footer { background: #2c3e50; color: white; padding: 40px 0 20px; margin-top: 60px; text-align: center; }
        .footer-content { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 30px; text-align: left; }
        .footer-section h4 { margin-bottom: 15px; }
        .footer-section a { color: #bbb; text-decoration: none; }
        .bg-light { background-color: #f8f9fa; }
    </style>
</head>
<body>

<header class="header">
    <div class="container">
        <h1><?php bloginfo( 'name' ); ?></h1>
        <p><?php bloginfo( 'description' ); ?></p>
    </div>
</header>

<section class="hero">
    <div class="container">
        <h1>Bienvenido a mi Portafolio</h1>
        <p>Transformo espacios con arte profesional</p>
        <a href="#" class="btn">Ver Mis Obras</a>
    </div>
</section>

<section class="content">
    <div class="container">
        <h2 class="section-title">Mis Servicios</h2>
        <div class="services">
            <div class="service-card">
                <h3>Pintura Exterior</h3>
                <p>Fachadas y exteriores de casas con acabados profesionales.</p>
            </div>
            <div class="service-card">
                <h3>Pintura Interior</h3>
                <p>Diseño y pintura de interiores con los mejores acabados.</p>
            </div>
            <div class="service-card">
                <h3>Decoracion Especial</h3>
                <p>Efectos especiales, murales y decoracion personalizada.</p>
            </div>
        </div>
    </div>
</section>

<section class="content bg-light">
    <div class="container">
        <h2 class="section-title">Ultimos Proyectos</h2>
        <div class="gallery">
<?php
for ($i = 0; $i < 6; $i++) {
    $imagen = isset($imagenes_arte[$i]) ? $imagenes_arte[$i] : $imagenes_arte[0];
    echo '<div class="gallery-item"><img src="' . $imagen . '" alt="Proyecto ' . ($i + 1) . '" loading="lazy"></div>';
}
?>
        </div>
    </div>
</section>

<section class="content">
    <div class="container">
        <h2 class="section-title">Lo que dicen mis clientes</h2>
        <div class="testimonials">
            <div class="testimonial">
                <p><strong>"</strong>Excelente trabajo. Mi casa brilla con sus nuevos colores.<strong>"</strong></p>
                <strong>5 estrellas - Juan Rodriguez</strong>
            </div>
            <div class="testimonial">
                <p><strong>"</strong>Profesional en toda la palabra. Muy recomendado para pintar tu hogar.<strong>"</strong></p>
                <strong>5 estrellas - Maria Garcia</strong>
            </div>
            <div class="testimonial">
                <p><strong>"</strong>Perfecta atencion y calidad. Transformo mi casa en un espacio hermoso.<strong>"</strong></p>
                <strong>5 estrellas - Carlos Lopez</strong>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4><?php bloginfo( 'name' ); ?></h4>
                <p><?php bloginfo( 'description' ); ?></p>
            </div>
            <div class="footer-section">
                <h4>Servicios</h4>
                <ul style="list-style: none;">
                    <li><a href="#">Pintura Exterior</a></li>
                    <li><a href="#">Pintura Interior</a></li>
                    <li><a href="#">Decoracion Especial</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contacto</h4>
                <ul style="list-style: none;">
                    <li><a href="mailto:info@example.com">info@pinturas.com</a></li>
                    <li>+34 123 456 789</li>
                    <li>Tu Ubicacion</li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Redes Sociales</h4>
                <ul style="list-style: none;">
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Pinterest</a></li>
                </ul>
            </div>
        </div>
        <div style="border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px; font-size: 14px;">
            <p>Copyright <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?>. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

</body>
</html>
