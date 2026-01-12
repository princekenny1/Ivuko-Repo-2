<?php
/**
 * Ivuko Theme Functions
 *
 * Core theme setup, functionality, and features
 *
 * @package Ivuko
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Theme Version
 */
define('IVUKO_VERSION', '2.7.0');

/**
 * Theme Setup
 */
function ivuko_theme_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');

    // Custom image sizes for venue photos
    add_image_size('ivuko-hero', 1920, 1080, true);        // Hero images
    add_image_size('ivuko-venue-large', 1200, 800, true);  // Venue showcase
    add_image_size('ivuko-venue-medium', 800, 600, true);  // Gallery
    add_image_size('ivuko-venue-thumb', 400, 300, true);   // Thumbnails
    add_image_size('ivuko-square', 600, 600, true);        // Square images

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ivuko'),
        'footer' => __('Footer Menu', 'ivuko'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for core custom logo
    add_theme_support('custom-logo', array(
        'height'      => 120,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Add support for Block Styles
    add_theme_support('wp-block-styles');

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'ivuko_theme_setup');

/**
 * Set the content width in pixels
 */
function ivuko_content_width() {
    $GLOBALS['content_width'] = apply_filters('ivuko_content_width', 1200);
}
add_action('after_setup_theme', 'ivuko_content_width', 0);

/**
 * Enqueue scripts and styles
 */
function ivuko_scripts() {
    // Main stylesheet
    wp_enqueue_style('ivuko-style', get_stylesheet_uri(), array(), IVUKO_VERSION);

    // Component styles
    wp_enqueue_style('ivuko-components', get_template_directory_uri() . '/assets/css/components.css', array('ivuko-style'), IVUKO_VERSION);

    // Custom styles
    wp_enqueue_style('ivuko-custom', get_template_directory_uri() . '/assets/css/custom.css', array('ivuko-components'), IVUKO_VERSION);

    // Jazzy design enhancements
    wp_enqueue_style('ivuko-jazzy', get_template_directory_uri() . '/assets/css/jazzy-enhancements.css', array('ivuko-custom'), IVUKO_VERSION);

    // Main navigation script (for mobile menu)
    wp_enqueue_script('ivuko-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), IVUKO_VERSION, true);

    // Main theme script
    wp_enqueue_script('ivuko-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), IVUKO_VERSION, true);

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Pass PHP variables to JavaScript
    wp_localize_script('ivuko-script', 'ivukoData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ivuko-nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'ivuko_scripts');

/**
 * Register widget areas
 */
function ivuko_widgets_init() {
    // Primary sidebar
    register_sidebar(array(
        'name'          => __('Sidebar', 'ivuko'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'ivuko'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    // Footer widgets (4 columns)
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer %d', 'ivuko'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Footer column %d', 'ivuko'), $i),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ));
    }
}
add_action('widgets_init', 'ivuko_widgets_init');

/**
 * Custom excerpt length
 */
function ivuko_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'ivuko_excerpt_length', 999);

/**
 * Custom excerpt more
 */
function ivuko_excerpt_more($more) {
    return '&hellip;';
}
add_filter('excerpt_more', 'ivuko_excerpt_more');

/**
 * Add custom body classes
 */
function ivuko_body_classes($classes) {
    // Add class if sidebar is active
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }

    // Add class for page templates
    if (is_page_template()) {
        $classes[] = 'page-template';
    }

    return $classes;
}
add_filter('body_class', 'ivuko_body_classes');

/**
 * Custom template tags for this theme
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Customizer additions
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Custom post types and taxonomies
 */
require get_template_directory() . '/inc/custom-post-types.php';

/**
 * Seed sample event data on theme activation
 */
function ivuko_seed_sample_events() {
    // Check if we've already seeded
    if (get_option('ivuko_events_seeded')) {
        return;
    }

    // Sample events matching V2
    $events = array(
        array(
            'title'       => 'Spring Feast',
            'content'     => 'A celebration of new beginnings with our spring lambs and seasonal greens from the kitchen garden.',
            'date'        => date('Y-m-d H:i:s', strtotime('+30 days 18:00')),
            'price'       => 4500, // £45.00
            'location'    => 'Oak Barn',
            'category'    => 'feast',
            'image_url'   => get_template_directory_uri() . '/assets/images/community_craft1.jpg',
        ),
        array(
            'title'       => 'Butchery Workshop',
            'content'     => 'Learn the art of butchery with our head butcher. Includes a farm lunch.',
            'date'        => date('Y-m-d H:i:s', strtotime('+45 days 10:00')),
            'price'       => 12500, // £125.00
            'location'    => 'Old Mill',
            'category'    => 'workshop',
            'image_url'   => get_template_directory_uri() . '/assets/images/individual_maker_pots.jpg',
        ),
        array(
            'title'       => 'Courtyard Lunch',
            'content'     => 'Casual dining in our sunny courtyard. No reservation required for groups under 6.',
            'date'        => date('Y-m-d H:i:s', strtotime('+60 days 12:00')),
            'price'       => 2500, // £25.00
            'location'    => 'Courtyard',
            'category'    => 'lunch',
            'image_url'   => get_template_directory_uri() . '/assets/images/community_craft2.jpg',
        ),
    );

    foreach ($events as $event_data) {
        // Create event post
        $post_id = wp_insert_post(array(
            'post_title'   => $event_data['title'],
            'post_content' => $event_data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'event',
            'post_excerpt' => $event_data['content'],
        ));

        if ($post_id) {
            // Set event meta
            update_post_meta($post_id, '_ivuko_event_date', $event_data['date']);
            update_post_meta($post_id, '_ivuko_event_price', $event_data['price']);
            update_post_meta($post_id, '_ivuko_event_location', $event_data['location']);
            update_post_meta($post_id, '_ivuko_event_category', $event_data['category']);

            // Set featured image from URL (requires allow_url_fopen)
            if (!empty($event_data['image_url'])) {
                ivuko_set_featured_image_from_url($post_id, $event_data['image_url'], $event_data['title']);
            }
        }
    }

    // Mark as seeded
    update_option('ivuko_events_seeded', true);
}
add_action('after_switch_theme', 'ivuko_seed_sample_events');

/**
 * Set featured image from URL
 */
function ivuko_set_featured_image_from_url($post_id, $image_url, $image_title = '') {
    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');

    // Download image
    $tmp = download_url($image_url);

    if (is_wp_error($tmp)) {
        return false;
    }

    // Set file array
    $file_array = array(
        'name'     => basename($image_url) . '.jpg',
        'tmp_name' => $tmp,
    );

    // Upload image
    $id = media_handle_sideload($file_array, $post_id, $image_title);

    if (is_wp_error($id)) {
        @unlink($file_array['tmp_name']);
        return false;
    }

    // Set as featured image
    set_post_thumbnail($post_id, $id);

    return true;
}

/**
 * Handle booking form submission via AJAX
 */
function ivuko_submit_booking() {
    // Verify nonce
    if (!isset($_POST['booking_nonce']) || !wp_verify_nonce($_POST['booking_nonce'], 'ivuko_booking_nonce')) {
        wp_send_json_error(array('message' => __('Security check failed.', 'ivuko')));
    }

    // Sanitize and validate inputs
    $event_id = isset($_POST['event_id']) ? absint($_POST['event_id']) : 0;
    $name = isset($_POST['booking_name']) ? sanitize_text_field($_POST['booking_name']) : '';
    $email = isset($_POST['booking_email']) ? sanitize_email($_POST['booking_email']) : '';
    $guests = isset($_POST['booking_guests']) ? absint($_POST['booking_guests']) : 0;
    $message = isset($_POST['booking_message']) ? sanitize_textarea_field($_POST['booking_message']) : '';

    // Validate required fields
    if (!$event_id || !$name || !$email || !$guests) {
        wp_send_json_error(array('message' => __('Please fill in all required fields.', 'ivuko')));
    }

    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Please enter a valid email address.', 'ivuko')));
    }

    // Get event details
    $event = get_post($event_id);
    if (!$event || $event->post_type !== 'event') {
        wp_send_json_error(array('message' => __('Invalid event.', 'ivuko')));
    }

    // Create booking post
    $booking_title = sprintf(__('Booking: %s - %s', 'ivuko'), $name, $event->post_title);
    $booking_id = wp_insert_post(array(
        'post_title'   => $booking_title,
        'post_type'    => 'booking',
        'post_status'  => 'publish',
    ));

    if (is_wp_error($booking_id)) {
        wp_send_json_error(array('message' => __('Failed to create booking. Please try again.', 'ivuko')));
    }

    // Save booking meta
    update_post_meta($booking_id, '_ivuko_booking_event_id', $event_id);
    update_post_meta($booking_id, '_ivuko_booking_name', $name);
    update_post_meta($booking_id, '_ivuko_booking_email', $email);
    update_post_meta($booking_id, '_ivuko_booking_guests', $guests);
    update_post_meta($booking_id, '_ivuko_booking_message', $message);
    update_post_meta($booking_id, '_ivuko_booking_status', 'pending');

    // Send email notification to admin
    $admin_email = get_option('admin_email');
    $event_date = get_post_meta($event_id, '_ivuko_event_date', true);

    $email_subject = sprintf(__('[%s] New Booking Request', 'ivuko'), get_bloginfo('name'));
    $email_body = sprintf(
        __("New booking request received:\n\nEvent: %s\nDate: %s\nName: %s\nEmail: %s\nGuests: %d\nMessage: %s\n\nView booking: %s", 'ivuko'),
        $event->post_title,
        $event_date ? date_i18n('F j, Y g:i a', strtotime($event_date)) : 'N/A',
        $name,
        $email,
        $guests,
        $message ? $message : 'None',
        admin_url('post.php?post=' . $booking_id . '&action=edit')
    );

    wp_mail($admin_email, $email_subject, $email_body);

    // Send confirmation email to customer
    $customer_subject = sprintf(__('Booking Request Received - %s', 'ivuko'), $event->post_title);
    $customer_body = sprintf(
        __("Dear %s,\n\nThank you for your booking request for %s.\n\nWe have received your request for %d guest(s) and will confirm your booking within 24 hours.\n\nBest regards,\n%s", 'ivuko'),
        $name,
        $event->post_title,
        $guests,
        get_bloginfo('name')
    );

    wp_mail($email, $customer_subject, $customer_body);

    wp_send_json_success(array(
        'message' => __('Your booking request has been submitted successfully! We will confirm via email within 24 hours.', 'ivuko')
    ));
}
add_action('wp_ajax_ivuko_submit_booking', 'ivuko_submit_booking');
add_action('wp_ajax_nopriv_ivuko_submit_booking', 'ivuko_submit_booking');

/**
 * Ensure a Contact page exists and is linked to the contact template.
 */
function ivuko_ensure_contact_page() {
    // Avoid repeated creation if it already exists.
    if (get_option('ivuko_contact_page_created')) {
        return;
    }

    // Look for an existing contact page by path.
    $contact_page = get_page_by_path('contact');

    if ($contact_page && $contact_page instanceof WP_Post) {
        // Ensure template is applied.
        update_post_meta($contact_page->ID, '_wp_page_template', 'page-templates/template-contact.php');
        update_option('ivuko_contact_page_created', true);
        return;
    }

    // Create the contact page if it does not exist.
    $contact_id = wp_insert_post(array(
        'post_title'   => __('Contact', 'ivuko'),
        'post_name'    => 'contact',
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_content' => __('We would love to hear from you. Please reach out with any enquiry.', 'ivuko'),
    ));

    if (!is_wp_error($contact_id) && $contact_id) {
        update_post_meta($contact_id, '_wp_page_template', 'page-templates/template-contact.php');
        update_option('ivuko_contact_page_created', true);
    }
}
add_action('init', 'ivuko_ensure_contact_page');

/**
 * Handle inquiry form submission via AJAX
 */
function ivuko_submit_inquiry() {
    // Verify nonce
    if (!isset($_POST['inquiry_nonce']) || !wp_verify_nonce($_POST['inquiry_nonce'], 'ivuko_inquiry_nonce')) {
        wp_send_json_error(array('message' => __('Security check failed.', 'ivuko')));
    }

    // Sanitize and validate inputs
    $name = isset($_POST['inquiry_name']) ? sanitize_text_field($_POST['inquiry_name']) : '';
    $email = isset($_POST['inquiry_email']) ? sanitize_email($_POST['inquiry_email']) : '';
    $phone = isset($_POST['inquiry_phone']) ? sanitize_text_field($_POST['inquiry_phone']) : '';
    $type = isset($_POST['inquiry_type']) ? sanitize_text_field($_POST['inquiry_type']) : 'general';
    $message = isset($_POST['inquiry_message']) ? sanitize_textarea_field($_POST['inquiry_message']) : '';

    // Validate required fields
    if (!$name || !$email || !$message) {
        wp_send_json_error(array('message' => __('Please fill in all required fields.', 'ivuko')));
    }

    if (!is_email($email)) {
        wp_send_json_error(array('message' => __('Please enter a valid email address.', 'ivuko')));
    }

    // Create inquiry post
    $inquiry_title = sprintf(__('Inquiry: %s - %s', 'ivuko'), ucfirst($type), $name);
    $inquiry_id = wp_insert_post(array(
        'post_title'   => $inquiry_title,
        'post_type'    => 'inquiry',
        'post_status'  => 'publish',
    ));

    if (is_wp_error($inquiry_id)) {
        wp_send_json_error(array('message' => __('Failed to submit inquiry. Please try again.', 'ivuko')));
    }

    // Save inquiry meta
    update_post_meta($inquiry_id, '_ivuko_inquiry_name', $name);
    update_post_meta($inquiry_id, '_ivuko_inquiry_email', $email);
    update_post_meta($inquiry_id, '_ivuko_inquiry_phone', $phone);
    update_post_meta($inquiry_id, '_ivuko_inquiry_type', $type);
    update_post_meta($inquiry_id, '_ivuko_inquiry_message', $message);

    // Send email notification to admin
    $admin_email = get_option('admin_email');

    $email_subject = sprintf(__('[%s] New %s Inquiry', 'ivuko'), get_bloginfo('name'), ucfirst($type));
    $email_body = sprintf(
        __("New inquiry received:\n\nType: %s\nName: %s\nEmail: %s\nPhone: %s\n\nMessage:\n%s\n\nView inquiry: %s", 'ivuko'),
        ucfirst($type),
        $name,
        $email,
        $phone ? $phone : 'Not provided',
        $message,
        admin_url('post.php?post=' . $inquiry_id . '&action=edit')
    );

    wp_mail($admin_email, $email_subject, $email_body);

    // Send confirmation email to customer
    $customer_subject = sprintf(__('Thank you for your inquiry - %s', 'ivuko'), get_bloginfo('name'));
    $customer_body = sprintf(
        __("Dear %s,\n\nThank you for your inquiry about %s at %s.\n\nWe have received your message and will get back to you as soon as possible, typically within 24 hours.\n\nBest regards,\n%s Team", 'ivuko'),
        $name,
        $type === 'wedding' ? 'hosting your wedding' : 'our venue',
        get_bloginfo('name'),
        get_bloginfo('name')
    );

    wp_mail($email, $customer_subject, $customer_body);

    wp_send_json_success(array(
        'message' => __('Thank you for your enquiry! We will be in touch shortly.', 'ivuko')
    ));
}
add_action('wp_ajax_ivuko_submit_inquiry', 'ivuko_submit_inquiry');
add_action('wp_ajax_nopriv_ivuko_submit_inquiry', 'ivuko_submit_inquiry');
