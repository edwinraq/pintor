/**
 * JavaScript principal del tema
 */

jQuery(document).ready(function ($) {
    // Animaciones suaves en navegación
    $('a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').stop().animate(
                {
                    scrollTop: target.offset().top - 100
                },
                1000
            );
        }
    });

    // Efecto hover en galería
    $('.gallery-item').hover(
        function () {
            $(this).find('img').css('transform', 'scale(1.1)');
        },
        function () {
            $(this).find('img').css('transform', 'scale(1)');
        }
    );

    // Lazy load para imágenes
    if ('IntersectionObserver' in window) {
        const images = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        images.forEach(img => imageObserver.observe(img));
    }

    // Menú móvil
    $('.menu-toggle').on('click', function () {
        $('.primary-navigation').slideToggle();
    });

    console.log('Tema Pintor cargado correctamente');
});
