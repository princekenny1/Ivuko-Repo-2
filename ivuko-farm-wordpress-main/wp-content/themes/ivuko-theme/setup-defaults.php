<?php
/**
 * WP-CLI Script to set Ivuko theme defaults
 *
 * Usage: wp eval-file wp-content/themes/ivuko-theme/setup-defaults.php
 *
 * This script sets all theme_mod values to match the Ivuko branding.
 * Run this once after theme installation to populate the database with defaults.
 *
 * @package Ivuko
 * @since 1.0.0
 */

if (!defined('WP_CLI') || !WP_CLI) {
    die('This script can only be run via WP-CLI');
}

WP_CLI::line('Setting Ivuko theme defaults...');

// Hero Section
set_theme_mod('ivuko_hero_title', 'Ivuko Farm');
set_theme_mod('ivuko_hero_subtitle', 'A place for feasts, weddings and seasonal events in the heart of Rwanda.');
set_theme_mod('ivuko_hero_image', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80');
set_theme_mod('ivuko_hero_cta_primary_text', 'Upcoming Feasts');
set_theme_mod('ivuko_hero_cta_primary_link', '/events');
set_theme_mod('ivuko_hero_cta_secondary_text', 'Weddings');
set_theme_mod('ivuko_hero_cta_secondary_link', '/weddings');

WP_CLI::success('Hero section defaults set!');

// Contact Information
set_theme_mod('ivuko_phone', '+250 000 000 000');
set_theme_mod('ivuko_email', 'info@ivuko.rw');
set_theme_mod('ivuko_address', 'Ivuko Farm, Rutobwe, Rwanda');

WP_CLI::success('Contact information defaults set!');

// Social Media
set_theme_mod('ivuko_instagram', 'https://www.instagram.com/ivukohospitality?igsh=b25yYmJnbzRhemly');
set_theme_mod('ivuko_facebook', ''); // Empty - customer can add if needed
set_theme_mod('ivuko_twitter', '');  // Empty - customer can add if needed
set_theme_mod('ivuko_pinterest', ''); // Empty - customer can add if needed

WP_CLI::success('Social media defaults set!');

// About/Story Section
set_theme_mod('ivuko_about_title', 'Our Story');
set_theme_mod('ivuko_about_text', 'Ivuko is a 100-acre organic farm situated in a hidden valley near Kigali. We are passionate about producing high-quality organic beef and lamb, and sharing our love for seasonal food through our legendary farm feasts and events.');
set_theme_mod('ivuko_about_link', '/farm-story');

WP_CLI::success('About section defaults set!');

// Wedding Section
set_theme_mod('ivuko_wedding_title', 'Weddings');
set_theme_mod('ivuko_wedding_text', 'From our beautifully restored oak barn to the atmospheric courtyard and Mill house, Ivuko provides a stunning backdrop for relaxed, rustic weddings.');
set_theme_mod('ivuko_wedding_link', '/weddings');

WP_CLI::success('Wedding section defaults set!');

// Contact Link
set_theme_mod('ivuko_contact_link', '/contact');

WP_CLI::success('Contact link default set!');

// Farm Story Page
set_theme_mod('ivuko_farm_heading', 'The Journey of Ivuko Farm');
set_theme_mod('ivuko_farm_intro', 'For over three decades, Ivuko Farm has been a beacon of organic farming excellence in Rwanda. Our story is one of passion, dedication, and a deep connection to the land that surrounds us.');

set_theme_mod('ivuko_story_1_title', 'Our Beginning');
set_theme_mod('ivuko_story_1_text', 'Ivuko Farm began with a simple dream: to create a sustainable, organic farm that would not only produce exceptional food but also become a gathering place for our community. Our founders saw the potential in these historic Rwandan fields and barns, transforming them into the thriving farm you see today.');

set_theme_mod('ivuko_story_2_title', 'Organic Farming');
set_theme_mod('ivuko_story_2_text', 'From day one, we committed to organic farming practices. We believe that working with nature, rather than against it, produces healthier animals, better food, and a more sustainable future. Our organic certification is more than a label—it\'s a promise to our land, our animals, and our community.');

set_theme_mod('ivuko_story_3_title', 'Community & Events');
set_theme_mod('ivuko_story_3_text', 'What started as a farm quickly became something more—a place where people gather to celebrate, learn, and connect. Our famous farm feasts bring together neighbors and visitors for unforgettable meals featuring our own produce and meat. Our restored barn has become a beloved venue for weddings and special occasions.');

set_theme_mod('ivuko_story_4_title', 'Experience Ivuko Farm');
set_theme_mod('ivuko_story_4_text', 'Today, Ivuko Farm continues to evolve while staying true to our founding principles. Whether you\'re here for a feast, a wedding, or simply to explore our farm shop, we invite you to experience the magic of this special place. Come see where exceptional food and unforgettable memories are made.');

WP_CLI::success('Farm story defaults set!');

// Weddings Page
set_theme_mod('ivuko_weddings_title', 'Weddings at Ivuko');
set_theme_mod('ivuko_weddings_description', 'Ivuko Farm offers a beautiful, rustic setting for weddings and celebrations. Our historic barn, courtyard, and surrounding countryside provide the perfect backdrop for your special day.');

WP_CLI::success('Weddings page defaults set!');

WP_CLI::success('✓ All Ivuko theme defaults have been set successfully!');
WP_CLI::line('Your customer can now customize these values via Appearance > Customize in WordPress admin.');
