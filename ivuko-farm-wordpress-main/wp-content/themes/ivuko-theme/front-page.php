<?php
/**
 * Front Page Template (Homepage)
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php
    // Hero Section
    get_template_part('template-parts/hero-section');
    ?>

    <?php
    // Intro / About Section
    ?>
    <section class="section">
        <div class="container" style="max-width: 800px; text-align: center;">
            <span class="section-label"><?php echo esc_html__('Our Story', 'ivuko'); ?></span>
            <h2 class="section-title" style="font-size: 40px; margin-bottom: 32px;">
                <?php echo esc_html(get_theme_mod('ivuko_about_heading', 'Organic farming since 1782')); ?>
            </h2>
            <p class="section-description">
                <?php echo esc_html(get_theme_mod('ivuko_about_text', 'Ivuko is a 100-acre organic farm situated in a hidden valley near Kigali. We are passionate about producing high-quality organic beef and lamb, and sharing our love for seasonal food through our legendary farm feasts and events.')); ?>
            </p>
        </div>
    </section>

    <?php
    // Featured Events/Feasts Section
    $events_args = array(
        'post_type'      => 'event',
        'posts_per_page' => 3,
        'meta_key'       => '_ivuko_event_date',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => array(
            array(
                'key'     => '_ivuko_event_date',
                'value'   => current_time('Y-m-d H:i:s'),
                'compare' => '>=',
                'type'    => 'DATETIME',
            ),
        ),
    );
    $events_query = new WP_Query($events_args);

    if ($events_query->have_posts()) :
    ?>
    <section id="events" class="section section-alt">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php esc_html_e('Seasonal Feasts', 'ivuko'); ?></h2>
                <p class="section-description">
                    <?php esc_html_e('Join us around the table for an unforgettable dining experience.', 'ivuko'); ?>
                </p>
            </div>

            <div class="grid grid-3">
                <?php
                while ($events_query->have_posts()) :
                    $events_query->the_post();
                    $event_date = get_post_meta(get_the_ID(), '_ivuko_event_date', true);
                    $event_price = get_post_meta(get_the_ID(), '_ivuko_event_price', true);
                ?>
                    <div class="card hover-elevate">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('ivuko-venue-medium', array('class' => 'card-image')); ?>
                            </a>
                        <?php endif; ?>

                        <div class="card-content">
                            <?php if ($event_date) : ?>
                                <div class="section-label" style="font-size: 12px; margin-bottom: 12px;">
                                    <?php echo esc_html(date_i18n('F j', strtotime($event_date))); ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="card-title" style="font-size: 20px;">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <p class="card-description" style="font-size: 14px; color: #5c5c5c;">
                                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary" style="width: 100%; border-color: #4a5d4e; color: #4a5d4e;">
                                <?php esc_html_e('Book Now', 'ivuko'); ?>
                            </a>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>

            <div class="text-center mt-xl">
                <a href="<?php echo esc_url(get_post_type_archive_link('event')); ?>" class="btn btn-secondary">
                    <?php esc_html_e('View all events →', 'ivuko'); ?>
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <?php
    // Contact CTA (homepage add-on)
    ?>
    <section class="section section-alt contact-strip">
        <div class="container contact-strip__inner">
            <div>
                <span class="section-label"><?php esc_html_e('Get in touch', 'ivuko'); ?></span>
                <h2 class="section-title" style="margin-bottom: 12px;"><?php esc_html_e('Plan a visit or ask a question', 'ivuko'); ?></h2>
                <p class="section-description" style="margin: 0;">
                    <?php esc_html_e('For weddings, feasts or stays, drop us a line and we will come back to you quickly.', 'ivuko'); ?>
                </p>
                <div class="contact-strip__meta">
                    <span><?php esc_html_e('Email', 'ivuko'); ?>: <a href="mailto:info@ivuko.rw">info@ivuko.rw</a></span>
                    <span><?php esc_html_e('Phone', 'ivuko'); ?>: <a href="tel:+250000000000">+250 000 000 000</a></span>
                </div>
            </div>
            <div class="contact-strip__actions">
                <a class="btn btn-primary btn-lg" href="<?php echo esc_url(get_theme_mod('ivuko_contact_link', '/contact')); ?>">
                    <?php esc_html_e('Contact page', 'ivuko'); ?>
                </a>
                <a class="btn btn-outline btn-lg" href="https://www.google.com/maps?q=-1.9871111,29.8427778" target="_blank" rel="noopener">
                    <?php esc_html_e('Find us', 'ivuko'); ?>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
