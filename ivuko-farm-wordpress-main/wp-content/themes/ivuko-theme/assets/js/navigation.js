/**
 * Navigation Script
 * Handles mobile menu toggle and submenu interactions
 *
 * @package Ivuko
 */

(function() {
    'use strict';

    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-navigation');

    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', function() {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !expanded);
            navigation.classList.toggle('toggled');
        });
    }

    // Handle submenu on mobile
    const menuItems = document.querySelectorAll('.main-navigation .menu-item-has-children');

    menuItems.forEach(function(item) {
        const link = item.querySelector('a');
        const submenu = item.querySelector('.sub-menu');

        if (link && submenu) {
            // Create dropdown toggle button
            const button = document.createElement('button');
            button.className = 'submenu-toggle';
            button.setAttribute('aria-expanded', 'false');
            button.innerHTML = '<span class="screen-reader-text">Expand child menu</span>';

            link.parentNode.insertBefore(button, link.nextSibling);

            button.addEventListener('click', function(e) {
                e.preventDefault();
                const expanded = button.getAttribute('aria-expanded') === 'true';
                button.setAttribute('aria-expanded', !expanded);
                submenu.classList.toggle('toggled');
            });
        }
    });

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (navigation && navigation.classList.contains('toggled')) {
            if (!navigation.contains(e.target) && !menuToggle.contains(e.target)) {
                menuToggle.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('toggled');
            }
        }
    });

    // Sticky header on scroll
    let lastScroll = 0;
    const header = document.getElementById('masthead');

    if (header) {
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                header.classList.add('sticky');
            } else {
                header.classList.remove('sticky');
            }

            lastScroll = currentScroll;
        });
    }

})();
