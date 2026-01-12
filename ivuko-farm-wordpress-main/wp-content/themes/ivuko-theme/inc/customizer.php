<?php
/**
 * Theme Customizer
 *
 * @package Ivuko
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add customizer settings
 */
function ivuko_customize_register($wp_customize) {

    // Hero Section
    $wp_customize->add_section('ivuko_hero', array(
        'title'    => __('Homepage Hero', 'ivuko'),
        'priority' => 30,
    ));

    // Hero Title
    $wp_customize->add_setting('ivuko_hero_title', array(
        'default'           => __('Ivuko Farm', 'ivuko'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ivuko_hero_title', array(
        'label'   => __('Hero Title', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('ivuko_hero_subtitle', array(
        'default'           => __('A place for feasts, weddings and seasonal events in the heart of Rwanda.', 'ivuko'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('ivuko_hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'textarea',
    ));

    // Hero Image
    $wp_customize->add_setting('ivuko_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ivuko_hero_image', array(
        'label'   => __('Hero Background Image URL', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'url',
    ));

    // Hero CTA Primary Text
    $wp_customize->add_setting('ivuko_hero_cta_primary_text', array(
        'default'           => __('Upcoming Feasts', 'ivuko'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ivuko_hero_cta_primary_text', array(
        'label'   => __('Primary Button Text', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'text',
    ));

    // Hero CTA Primary Link
    $wp_customize->add_setting('ivuko_hero_cta_primary_link', array(
        'default'           => '/events',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ivuko_hero_cta_primary_link', array(
        'label'   => __('Primary Button Link', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'url',
    ));

    // Hero CTA Secondary Text
    $wp_customize->add_setting('ivuko_hero_cta_secondary_text', array(
        'default'           => __('Weddings', 'ivuko'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ivuko_hero_cta_secondary_text', array(
        'label'   => __('Secondary Button Text', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'text',
    ));

    // Hero CTA Secondary Link
    $wp_customize->add_setting('ivuko_hero_cta_secondary_link', array(
        'default'           => '/weddings',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ivuko_hero_cta_secondary_link', array(
        'label'   => __('Secondary Button Link', 'ivuko'),
        'section' => 'ivuko_hero',
        'type'    => 'url',
    ));

    // Contact Information Section
    $wp_customize->add_section('ivuko_contact', array(
        'title'    => __('Contact Information', 'ivuko'),
        'priority' => 40,
    ));

    // Phone
    $wp_customize->add_setting('ivuko_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ivuko_phone', array(
        'label'   => __('Phone Number', 'ivuko'),
        'section' => 'ivuko_contact',
        'type'    => 'text',
    ));

    // Email
    $wp_customize->add_setting('ivuko_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));

    $wp_customize->add_control('ivuko_email', array(
        'label'   => __('Email Address', 'ivuko'),
        'section' => 'ivuko_contact',
        'type'    => 'email',
    ));

    // Address
    $wp_customize->add_setting('ivuko_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('ivuko_address', array(
        'label'   => __('Address', 'ivuko'),
        'section' => 'ivuko_contact',
        'type'    => 'textarea',
    ));

    // Social Media Section
    $wp_customize->add_section('ivuko_social', array(
        'title'    => __('Social Media', 'ivuko'),
        'priority' => 50,
    ));

    $social_networks = array(
        'facebook'  => 'Facebook',
        'instagram' => 'Instagram',
        'twitter'   => 'Twitter',
        'pinterest' => 'Pinterest',
    );

    foreach ($social_networks as $network => $label) {
        $wp_customize->add_setting('ivuko_' . $network, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control('ivuko_' . $network, array(
            'label'   => $label . ' ' . __('URL', 'ivuko'),
            'section' => 'ivuko_social',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'ivuko_customize_register');
