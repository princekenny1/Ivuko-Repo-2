<?php
/**
 * Custom Post Types and Taxonomies
 *
 * @package Ivuko
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Venues Custom Post Type
 */
function ivuko_register_venues_post_type() {
    $labels = array(
        'name'                  => _x('Venues', 'Post type general name', 'ivuko'),
        'singular_name'         => _x('Venue', 'Post type singular name', 'ivuko'),
        'menu_name'             => _x('Venues', 'Admin Menu text', 'ivuko'),
        'name_admin_bar'        => _x('Venue', 'Add New on Toolbar', 'ivuko'),
        'add_new'               => __('Add New', 'ivuko'),
        'add_new_item'          => __('Add New Venue', 'ivuko'),
        'new_item'              => __('New Venue', 'ivuko'),
        'edit_item'             => __('Edit Venue', 'ivuko'),
        'view_item'             => __('View Venue', 'ivuko'),
        'all_items'             => __('All Venues', 'ivuko'),
        'search_items'          => __('Search Venues', 'ivuko'),
        'parent_item_colon'     => __('Parent Venues:', 'ivuko'),
        'not_found'             => __('No venues found.', 'ivuko'),
        'not_found_in_trash'    => __('No venues found in Trash.', 'ivuko'),
        'featured_image'        => _x('Venue Cover Image', 'Overrides the "Featured Image" phrase', 'ivuko'),
        'set_featured_image'    => _x('Set cover image', 'Overrides the "Set featured image" phrase', 'ivuko'),
        'remove_featured_image' => _x('Remove cover image', 'Overrides the "Remove featured image" phrase', 'ivuko'),
        'use_featured_image'    => _x('Use as cover image', 'Overrides the "Use as featured image" phrase', 'ivuko'),
        'archives'              => _x('Venue archives', 'The post type archive label used in nav menus', 'ivuko'),
        'insert_into_item'      => _x('Insert into venue', 'Overrides the "Insert into post" phrase', 'ivuko'),
        'uploaded_to_this_item' => _x('Uploaded to this venue', 'Overrides the "Uploaded to this post" phrase', 'ivuko'),
        'filter_items_list'     => _x('Filter venues list', 'Screen reader text for the filter links', 'ivuko'),
        'items_list_navigation' => _x('Venues list navigation', 'Screen reader text for the pagination', 'ivuko'),
        'items_list'            => _x('Venues list', 'Screen reader text for the items list', 'ivuko'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'venues'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-location-alt',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest'       => true,
    );

    register_post_type('venue', $args);
}
add_action('init', 'ivuko_register_venues_post_type');

/**
 * Register Venue Type Taxonomy
 */
function ivuko_register_venue_type_taxonomy() {
    $labels = array(
        'name'              => _x('Venue Types', 'taxonomy general name', 'ivuko'),
        'singular_name'     => _x('Venue Type', 'taxonomy singular name', 'ivuko'),
        'search_items'      => __('Search Venue Types', 'ivuko'),
        'all_items'         => __('All Venue Types', 'ivuko'),
        'parent_item'       => __('Parent Venue Type', 'ivuko'),
        'parent_item_colon' => __('Parent Venue Type:', 'ivuko'),
        'edit_item'         => __('Edit Venue Type', 'ivuko'),
        'update_item'       => __('Update Venue Type', 'ivuko'),
        'add_new_item'      => __('Add New Venue Type', 'ivuko'),
        'new_item_name'     => __('New Venue Type Name', 'ivuko'),
        'menu_name'         => __('Venue Types', 'ivuko'),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => false,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'venue-type'),
    );

    register_taxonomy('venue_type', array('venue'), $args);
}
add_action('init', 'ivuko_register_venue_type_taxonomy');

/**
 * Add custom meta boxes for Venues
 */
function ivuko_add_venue_meta_boxes() {
    add_meta_box(
        'venue_details',
        __('Venue Details', 'ivuko'),
        'ivuko_venue_details_callback',
        'venue',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ivuko_add_venue_meta_boxes');

/**
 * Venue details meta box callback
 */
function ivuko_venue_details_callback($post) {
    wp_nonce_field('ivuko_save_venue_details', 'ivuko_venue_details_nonce');

    $capacity = get_post_meta($post->ID, '_ivuko_venue_capacity', true);
    $location = get_post_meta($post->ID, '_ivuko_venue_location', true);
    $amenities = get_post_meta($post->ID, '_ivuko_venue_amenities', true);
    ?>
    <p>
        <label for="ivuko_venue_capacity"><strong><?php _e('Capacity', 'ivuko'); ?>:</strong></label><br>
        <input type="number" id="ivuko_venue_capacity" name="ivuko_venue_capacity" value="<?php echo esc_attr($capacity); ?>" class="regular-text">
    </p>
    <p>
        <label for="ivuko_venue_location"><strong><?php _e('Location/Area', 'ivuko'); ?>:</strong></label><br>
        <input type="text" id="ivuko_venue_location" name="ivuko_venue_location" value="<?php echo esc_attr($location); ?>" class="regular-text">
    </p>
    <p>
        <label for="ivuko_venue_amenities"><strong><?php _e('Amenities', 'ivuko'); ?>:</strong></label><br>
        <textarea id="ivuko_venue_amenities" name="ivuko_venue_amenities" rows="5" class="large-text"><?php echo esc_textarea($amenities); ?></textarea>
        <br><small><?php _e('One amenity per line', 'ivuko'); ?></small>
    </p>
    <?php
}

/**
 * Save venue details
 */
function ivuko_save_venue_details($post_id) {
    if (!isset($_POST['ivuko_venue_details_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['ivuko_venue_details_nonce'], 'ivuko_save_venue_details')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['ivuko_venue_capacity'])) {
        update_post_meta($post_id, '_ivuko_venue_capacity', sanitize_text_field($_POST['ivuko_venue_capacity']));
    }

    if (isset($_POST['ivuko_venue_location'])) {
        update_post_meta($post_id, '_ivuko_venue_location', sanitize_text_field($_POST['ivuko_venue_location']));
    }

    if (isset($_POST['ivuko_venue_amenities'])) {
        update_post_meta($post_id, '_ivuko_venue_amenities', sanitize_textarea_field($_POST['ivuko_venue_amenities']));
    }
}
add_action('save_post', 'ivuko_save_venue_details');

/**
 * Register Events Custom Post Type
 */
function ivuko_register_events_post_type() {
    $labels = array(
        'name'                  => _x('Events', 'Post type general name', 'ivuko'),
        'singular_name'         => _x('Event', 'Post type singular name', 'ivuko'),
        'menu_name'             => _x('Events', 'Admin Menu text', 'ivuko'),
        'name_admin_bar'        => _x('Event', 'Add New on Toolbar', 'ivuko'),
        'add_new'               => __('Add New', 'ivuko'),
        'add_new_item'          => __('Add New Event', 'ivuko'),
        'new_item'              => __('New Event', 'ivuko'),
        'edit_item'             => __('Edit Event', 'ivuko'),
        'view_item'             => __('View Event', 'ivuko'),
        'all_items'             => __('All Events', 'ivuko'),
        'search_items'          => __('Search Events', 'ivuko'),
        'not_found'             => __('No events found.', 'ivuko'),
        'not_found_in_trash'    => __('No events found in Trash.', 'ivuko'),
        'featured_image'        => _x('Event Image', 'Overrides the "Featured Image" phrase', 'ivuko'),
        'set_featured_image'    => _x('Set event image', 'Overrides the "Set featured image" phrase', 'ivuko'),
        'remove_featured_image' => _x('Remove event image', 'Overrides the "Remove featured image" phrase', 'ivuko'),
        'use_featured_image'    => _x('Use as event image', 'Overrides the "Use as featured image" phrase', 'ivuko'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'events'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'       => true,
    );

    register_post_type('event', $args);
}
add_action('init', 'ivuko_register_events_post_type');

/**
 * Register Event Category Taxonomy
 */
function ivuko_register_event_category_taxonomy() {
    $labels = array(
        'name'              => _x('Event Categories', 'taxonomy general name', 'ivuko'),
        'singular_name'     => _x('Event Category', 'taxonomy singular name', 'ivuko'),
        'search_items'      => __('Search Event Categories', 'ivuko'),
        'all_items'         => __('All Categories', 'ivuko'),
        'edit_item'         => __('Edit Category', 'ivuko'),
        'update_item'       => __('Update Category', 'ivuko'),
        'add_new_item'      => __('Add New Category', 'ivuko'),
        'new_item_name'     => __('New Category Name', 'ivuko'),
        'menu_name'         => __('Categories', 'ivuko'),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_nav_menus' => true,
        'show_tagcloud'     => false,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'event-category'),
    );

    register_taxonomy('event_category', array('event'), $args);
}
add_action('init', 'ivuko_register_event_category_taxonomy');

/**
 * Add custom meta boxes for Events
 */
function ivuko_add_event_meta_boxes() {
    add_meta_box(
        'event_details',
        __('Event Details', 'ivuko'),
        'ivuko_event_details_callback',
        'event',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ivuko_add_event_meta_boxes');

/**
 * Event details meta box callback
 */
function ivuko_event_details_callback($post) {
    wp_nonce_field('ivuko_save_event_details', 'ivuko_event_details_nonce');

    $event_date = get_post_meta($post->ID, '_ivuko_event_date', true);
    $event_price = get_post_meta($post->ID, '_ivuko_event_price', true);
    $event_location = get_post_meta($post->ID, '_ivuko_event_location', true);
    $event_category = get_post_meta($post->ID, '_ivuko_event_category', true);
    ?>
    <p>
        <label for="ivuko_event_date"><strong><?php _e('Event Date & Time', 'ivuko'); ?>:</strong></label><br>
        <input type="datetime-local" id="ivuko_event_date" name="ivuko_event_date"
               value="<?php echo $event_date ? esc_attr(date('Y-m-d\TH:i', strtotime($event_date))) : ''; ?>"
               class="regular-text">
        <br><small><?php _e('Select the date and time of the event', 'ivuko'); ?></small>
    </p>
    <p>
        <label for="ivuko_event_price"><strong><?php _e('Price (in pence/cents)', 'ivuko'); ?>:</strong></label><br>
        <input type="number" id="ivuko_event_price" name="ivuko_event_price"
               value="<?php echo esc_attr($event_price); ?>"
               class="regular-text" min="0" step="1">
        <br><small><?php _e('Enter price in pence (e.g., 4500 for £45.00)', 'ivuko'); ?></small>
    </p>
    <p>
        <label for="ivuko_event_location"><strong><?php _e('Location', 'ivuko'); ?>:</strong></label><br>
        <input type="text" id="ivuko_event_location" name="ivuko_event_location"
               value="<?php echo esc_attr($event_location); ?>"
               class="regular-text">
        <br><small><?php _e('E.g., Oak Barn, Courtyard, Old Mill', 'ivuko'); ?></small>
    </p>
    <p>
        <label for="ivuko_event_category"><strong><?php _e('Category Type', 'ivuko'); ?>:</strong></label><br>
        <select id="ivuko_event_category" name="ivuko_event_category" class="regular-text">
            <option value=""><?php _e('Select Category', 'ivuko'); ?></option>
            <option value="feast" <?php selected($event_category, 'feast'); ?>><?php _e('Feast', 'ivuko'); ?></option>
            <option value="workshop" <?php selected($event_category, 'workshop'); ?>><?php _e('Workshop', 'ivuko'); ?></option>
            <option value="lunch" <?php selected($event_category, 'lunch'); ?>><?php _e('Lunch', 'ivuko'); ?></option>
        </select>
    </p>
    <?php
}

/**
 * Save event details
 */
function ivuko_save_event_details($post_id) {
    if (!isset($_POST['ivuko_event_details_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['ivuko_event_details_nonce'], 'ivuko_save_event_details')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['ivuko_event_date'])) {
        $date = sanitize_text_field($_POST['ivuko_event_date']);
        if ($date) {
            update_post_meta($post_id, '_ivuko_event_date', date('Y-m-d H:i:s', strtotime($date)));
        }
    }

    if (isset($_POST['ivuko_event_price'])) {
        update_post_meta($post_id, '_ivuko_event_price', absint($_POST['ivuko_event_price']));
    }

    if (isset($_POST['ivuko_event_location'])) {
        update_post_meta($post_id, '_ivuko_event_location', sanitize_text_field($_POST['ivuko_event_location']));
    }

    if (isset($_POST['ivuko_event_category'])) {
        update_post_meta($post_id, '_ivuko_event_category', sanitize_text_field($_POST['ivuko_event_category']));
    }
}
add_action('save_post', 'ivuko_save_event_details');

/**
 * Register Bookings Custom Post Type
 */
function ivuko_register_bookings_post_type() {
    $labels = array(
        'name'                  => _x('Bookings', 'Post type general name', 'ivuko'),
        'singular_name'         => _x('Booking', 'Post type singular name', 'ivuko'),
        'menu_name'             => _x('Bookings', 'Admin Menu text', 'ivuko'),
        'name_admin_bar'        => _x('Booking', 'Add New on Toolbar', 'ivuko'),
        'add_new'               => __('Add New', 'ivuko'),
        'add_new_item'          => __('Add New Booking', 'ivuko'),
        'new_item'              => __('New Booking', 'ivuko'),
        'edit_item'             => __('Edit Booking', 'ivuko'),
        'view_item'             => __('View Booking', 'ivuko'),
        'all_items'             => __('All Bookings', 'ivuko'),
        'search_items'          => __('Search Bookings', 'ivuko'),
        'not_found'             => __('No bookings found.', 'ivuko'),
        'not_found_in_trash'    => __('No bookings found in Trash.', 'ivuko'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => false,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 26,
        'menu_icon'          => 'dashicons-tickets',
        'supports'           => array('title'),
        'show_in_rest'       => false,
    );

    register_post_type('booking', $args);
}
add_action('init', 'ivuko_register_bookings_post_type');

/**
 * Add custom meta boxes for Bookings
 */
function ivuko_add_booking_meta_boxes() {
    add_meta_box(
        'booking_details',
        __('Booking Details', 'ivuko'),
        'ivuko_booking_details_callback',
        'booking',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ivuko_add_booking_meta_boxes');

/**
 * Booking details meta box callback
 */
function ivuko_booking_details_callback($post) {
    $event_id = get_post_meta($post->ID, '_ivuko_booking_event_id', true);
    $name = get_post_meta($post->ID, '_ivuko_booking_name', true);
    $email = get_post_meta($post->ID, '_ivuko_booking_email', true);
    $guests = get_post_meta($post->ID, '_ivuko_booking_guests', true);
    $message = get_post_meta($post->ID, '_ivuko_booking_message', true);
    $status = get_post_meta($post->ID, '_ivuko_booking_status', true);

    $event_title = '';
    if ($event_id) {
        $event_post = get_post($event_id);
        if ($event_post) {
            $event_title = $event_post->post_title;
        }
    }
    ?>
    <table class="form-table">
        <tr>
            <th><strong><?php _e('Event', 'ivuko'); ?>:</strong></th>
            <td>
                <?php if ($event_title) : ?>
                    <a href="<?php echo esc_url(get_edit_post_link($event_id)); ?>">
                        <?php echo esc_html($event_title); ?>
                    </a>
                <?php else : ?>
                    <?php _e('N/A', 'ivuko'); ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><strong><?php _e('Customer Name', 'ivuko'); ?>:</strong></th>
            <td><?php echo esc_html($name); ?></td>
        </tr>
        <tr>
            <th><strong><?php _e('Email', 'ivuko'); ?>:</strong></th>
            <td><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></td>
        </tr>
        <tr>
            <th><strong><?php _e('Number of Guests', 'ivuko'); ?>:</strong></th>
            <td><?php echo esc_html($guests); ?></td>
        </tr>
        <?php if ($message) : ?>
        <tr>
            <th><strong><?php _e('Message', 'ivuko'); ?>:</strong></th>
            <td><?php echo nl2br(esc_html($message)); ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <th><strong><?php _e('Status', 'ivuko'); ?>:</strong></th>
            <td>
                <select name="ivuko_booking_status" id="ivuko_booking_status">
                    <option value="pending" <?php selected($status, 'pending'); ?>><?php _e('Pending', 'ivuko'); ?></option>
                    <option value="confirmed" <?php selected($status, 'confirmed'); ?>><?php _e('Confirmed', 'ivuko'); ?></option>
                    <option value="cancelled" <?php selected($status, 'cancelled'); ?>><?php _e('Cancelled', 'ivuko'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><strong><?php _e('Submitted', 'ivuko'); ?>:</strong></th>
            <td><?php echo esc_html(get_the_date('F j, Y g:i a', $post->ID)); ?></td>
        </tr>
    </table>
    <?php
    wp_nonce_field('ivuko_save_booking_status', 'ivuko_booking_status_nonce');
}

/**
 * Save booking status
 */
function ivuko_save_booking_status($post_id) {
    if (!isset($_POST['ivuko_booking_status_nonce'])) {
        return;
    }

    if (!wp_verify_nonce($_POST['ivuko_booking_status_nonce'], 'ivuko_save_booking_status')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['ivuko_booking_status'])) {
        update_post_meta($post_id, '_ivuko_booking_status', sanitize_text_field($_POST['ivuko_booking_status']));
    }
}
add_action('save_post', 'ivuko_save_booking_status');

/**
 * Register Inquiries Custom Post Type
 */
function ivuko_register_inquiries_post_type() {
    $labels = array(
        'name'                  => _x('Inquiries', 'Post type general name', 'ivuko'),
        'singular_name'         => _x('Inquiry', 'Post type singular name', 'ivuko'),
        'menu_name'             => _x('Inquiries', 'Admin Menu text', 'ivuko'),
        'all_items'             => __('All Inquiries', 'ivuko'),
        'view_item'             => __('View Inquiry', 'ivuko'),
        'search_items'          => __('Search Inquiries', 'ivuko'),
        'not_found'             => __('No inquiries found.', 'ivuko'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 27,
        'menu_icon'          => 'dashicons-email',
        'supports'           => array('title'),
        'show_in_rest'       => false,
    );

    register_post_type('inquiry', $args);
}
add_action('init', 'ivuko_register_inquiries_post_type');

/**
 * Add custom meta boxes for Inquiries
 */
function ivuko_add_inquiry_meta_boxes() {
    add_meta_box(
        'inquiry_details',
        __('Inquiry Details', 'ivuko'),
        'ivuko_inquiry_details_callback',
        'inquiry',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'ivuko_add_inquiry_meta_boxes');

/**
 * Inquiry details meta box callback
 */
function ivuko_inquiry_details_callback($post) {
    $name = get_post_meta($post->ID, '_ivuko_inquiry_name', true);
    $email = get_post_meta($post->ID, '_ivuko_inquiry_email', true);
    $phone = get_post_meta($post->ID, '_ivuko_inquiry_phone', true);
    $type = get_post_meta($post->ID, '_ivuko_inquiry_type', true);
    $message = get_post_meta($post->ID, '_ivuko_inquiry_message', true);
    ?>
    <table class="form-table">
        <tr>
            <th><strong><?php _e('Name', 'ivuko'); ?>:</strong></th>
            <td><?php echo esc_html($name); ?></td>
        </tr>
        <tr>
            <th><strong><?php _e('Email', 'ivuko'); ?>:</strong></th>
            <td><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></td>
        </tr>
        <?php if ($phone) : ?>
        <tr>
            <th><strong><?php _e('Phone', 'ivuko'); ?>:</strong></th>
            <td><a href="tel:<?php echo esc_attr($phone); ?>"><?php echo esc_html($phone); ?></a></td>
        </tr>
        <?php endif; ?>
        <tr>
            <th><strong><?php _e('Inquiry Type', 'ivuko'); ?>:</strong></th>
            <td><?php echo esc_html(ucfirst($type)); ?></td>
        </tr>
        <tr>
            <th><strong><?php _e('Message', 'ivuko'); ?>:</strong></th>
            <td><?php echo nl2br(esc_html($message)); ?></td>
        </tr>
        <tr>
            <th><strong><?php _e('Submitted', 'ivuko'); ?>:</strong></th>
            <td><?php echo esc_html(get_the_date('F j, Y g:i a', $post->ID)); ?></td>
        </tr>
    </table>
    <?php
}
