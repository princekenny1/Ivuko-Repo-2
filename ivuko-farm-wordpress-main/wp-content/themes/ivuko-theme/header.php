<?php
/**
 * The header template
 *
 * @package Ivuko
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e('Skip to content', 'ivuko'); ?>
    </a>

    <header id="masthead" class="site-header">
        <div class="container">
            <div class="header-inner">

                <!-- Logo -->
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        ?>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="site-logo-link">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/ivuko-logo.jpg" alt="<?php bloginfo('name'); ?>" class="site-logo">
                                <span class="site-name"><?php bloginfo('name'); ?></span>
                            </a>
                        </h1>
                        <?php
                    }
                    ?>
                </div>

                <!-- Primary Navigation -->
                <nav id="site-navigation" class="main-navigation">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <span class="menu-toggle-icon"></span>
                        <span class="screen-reader-text"><?php esc_html_e('Menu', 'ivuko'); ?></span>
                    </button>
                    <?php
                    // Use custom menu if exists, otherwise show default navigation
                    if (has_nav_menu('primary')) {
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'container'      => 'div',
                            'container_class' => 'menu-wrapper',
                            'fallback_cb'    => false,
                        ));
                    } else {
                        // Default fallback menu
                        ?>
                        <div class="menu-wrapper">
                            <ul id="primary-menu" class="menu">
                                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'ivuko'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/events/')); ?>"><?php esc_html_e('Events', 'ivuko'); ?></a></li>
                                <?php
                                // Get Farm Story page
                                $story_page = get_pages(array(
                                    'meta_key' => '_wp_page_template',
                                    'meta_value' => 'page-templates/template-farm-story.php'
                                ));
                                if (!empty($story_page)) {
                                    echo '<li><a href="' . esc_url(get_permalink($story_page[0]->ID)) . '">' . esc_html__('Our Story', 'ivuko') . '</a></li>';
                                }

                                // Get Contact page
                                $contact_page = get_pages(array(
                                    'meta_key'   => '_wp_page_template',
                                    'meta_value' => 'page-templates/template-contact.php',
                                ));
                                $contact_link = '';

                                if (!empty($contact_page)) {
                                    $contact_link = get_permalink($contact_page[0]->ID);
                                } else {
                                    $contact_by_slug = get_page_by_path('contact');
                                    if ($contact_by_slug) {
                                        $contact_link = get_permalink($contact_by_slug->ID);
                                    } else {
                                        $contact_link = home_url('/contact/');
                                    }
                                }

                                if ($contact_link) {
                                    echo '<li><a href="' . esc_url($contact_link) . '">' . esc_html__('Contact', 'ivuko') . '</a></li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <?php
                    }
                    ?>
                </nav>

            </div>
        </div>
    </header>

    <div id="content" class="site-content">
