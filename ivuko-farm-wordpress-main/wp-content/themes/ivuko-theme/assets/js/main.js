/**
 * Main JavaScript
 *
 * @package Ivuko
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        // Smooth scroll for anchor links
        $('a[href*="#"]:not([href="#"])').on('click', function() {
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && location.hostname === this.hostname) {
                let target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 800);
                    return false;
                }
            }
        });

        // Fade in elements on scroll
        function fadeInOnScroll() {
            $('.fade-in').each(function() {
                const elementTop = $(this).offset().top;
                const elementBottom = elementTop + $(this).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('visible');
                }
            });
        }

        $(window).on('scroll', fadeInOnScroll);
        fadeInOnScroll(); // Initial check

        // Gallery lightbox (if needed)
        // Can be implemented with a lightbox library

    });

})(jQuery);
