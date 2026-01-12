<?php
/**
 * Custom template tags for this theme
 *
 * @package Ivuko
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Prints HTML with meta information for the current post-date/time
 */
function ivuko_posted_on() {
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

    $time_string = sprintf(
        $time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );

    echo '<span class="posted-on">' . $time_string . '</span>';
}

/**
 * Prints HTML with meta information for the current author
 */
function ivuko_posted_by() {
    echo '<span class="byline">';
    echo esc_html__('by', 'ivuko') . ' ';
    echo '<span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span>';
    echo '</span>';
}

/**
 * Prints HTML with category links
 */
function ivuko_categories() {
    $categories_list = get_the_category_list(', ');
    if ($categories_list) {
        echo '<span class="cat-links">' . $categories_list . '</span>';
    }
}

/**
 * Display venue location if available
 */
function ivuko_venue_location() {
    $location = get_post_meta(get_the_ID(), '_ivuko_venue_location', true);
    if ($location) {
        echo '<span class="venue-location"><i class="icon-location"></i> ' . esc_html($location) . '</span>';
    }
}

/**
 * Display venue capacity if available
 */
function ivuko_venue_capacity() {
    $capacity = get_post_meta(get_the_ID(), '_ivuko_venue_capacity', true);
    if ($capacity) {
        echo '<span class="venue-capacity"><i class="icon-people"></i> ' . esc_html__('Capacity:', 'ivuko') . ' ' . esc_html($capacity) . '</span>';
    }
}
