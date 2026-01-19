<?php
/**
 * Página de inicio del sitio Pintor
 */
get_header();
?>

<section class="hero">
    <div class="container">
        <h1>Bienvenido a mi Portafolio</h1>
        <p>Transformo espacios con arte profesional</p>
        <a href="#" class="btn">Ver Mis Obras</a>
    </div>
</section>

<section class="content">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 40px;">Mis Servicios</h2>
        <div class="services">
            <div class="service-card">
                <h3> Cuadros Personalizados</h3>
                <p>Creo obras únicas según tus preferencias y estilo.</p>
            </div>
            <div class="service-card">
                <h3> Murales y Decoración</h3>
                <p>Diseño y ejecución de murales artísticos profesionales.</p>
            </div>
            <div class="service-card">
                <h3> Restauración</h3>
                <p>Restauro obras de arte con técnica profesional.</p>
            </div>
        </div>
    </div>
</section>

<section class="content" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 40px;">Últimos Proyectos</h2>
        <div class="gallery">
            <div class="gallery-item">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 5px; color: white; font-size: 18px; font-weight: bold;">
                    Retrato Familiar
                </div>
            </div>
            <div class="gallery-item">
                <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 5px; color: white; font-size: 18px; font-weight: bold;">
                    Paisaje Montaña
                </div>
            </div>
            <div class="gallery-item">
                <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 5px; color: white; font-size: 18px; font-weight: bold;">
                    Mural Comunitario
                </div>
            </div>
            <div class="gallery-item">
                <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 5px; color: white; font-size: 18px; font-weight: bold;">
                    Naturaleza Muerta
                </div>
            </div>
            <div class="gallery-item">
                <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 5px; color: white; font-size: 18px; font-weight: bold;">
                    Retrato Artístico
                </div>
            </div>
            <div class="gallery-item">
                <div style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); height: 250px; display: flex; align-items: center; justify-content: center; border-radius: 5px; color: white; font-size: 18px; font-weight: bold;">
                    Abstracciones
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 40px;">Lo que dicen mis clientes</h2>
        <div class="testimonials" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; border-left: 4px solid #e74c3c;">
                <p><strong>"</strong>Un artista increíble. Sus obras transformaron completamente nuestro espacio.<strong>"</strong></p>
                <strong> Cliente 1</strong>
            </div>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; border-left: 4px solid #e74c3c;">
                <p><strong>"</strong>Profesional, creativo y muy atento. Altamente recomendado para cualquier proyecto.<strong>"</strong></p>
                <strong> Cliente 2</strong>
            </div>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; border-left: 4px solid #e74c3c;">
                <p><strong>"</strong>Su arte tiene un don especial para capturar emociones y crear ambientes mágicos.<strong>"</strong></p>
                <strong> Cliente 3</strong>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
