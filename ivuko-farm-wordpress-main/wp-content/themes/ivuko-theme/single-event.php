<?php
/**
 * The template for displaying single Event
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();

while (have_posts()) :
    the_post();
    $event_date = get_post_meta(get_the_ID(), '_ivuko_event_date', true);
    $event_price = get_post_meta(get_the_ID(), '_ivuko_event_price', true);
    $event_location = get_post_meta(get_the_ID(), '_ivuko_event_location', true);
    $event_category = get_post_meta(get_the_ID(), '_ivuko_event_category', true);
?>

<main id="primary" class="site-main">

    <!-- Event Hero -->
    <section class="hero" style="height: 60vh; min-height: 400px;">
        <?php if (has_post_thumbnail()) : ?>
            <div class="hero-background" style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>');"></div>
        <?php endif; ?>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 56px;">
                <?php the_title(); ?>
            </h1>
        </div>
    </section>

    <!-- Event Details -->
    <section class="section">
        <div class="container" style="max-width: 900px;">

            <!-- Event Meta -->
            <div class="badge-group" style="margin-bottom: 32px; justify-content: center;">
                <?php if ($event_date) : ?>
                    <span class="badge" style="padding: 12px 20px; font-size: 16px;">
                        <span class="dashicons dashicons-calendar-alt" style="width: 20px; height: 20px;"></span>
                        <?php echo esc_html(date_i18n('l, j F Y', strtotime($event_date))); ?>
                    </span>
                <?php endif; ?>

                <?php if ($event_location) : ?>
                    <span class="badge" style="padding: 12px 20px; font-size: 16px;">
                        <span class="dashicons dashicons-location" style="width: 20px; height: 20px;"></span>
                        <?php echo esc_html($event_location); ?>
                    </span>
                <?php endif; ?>

                <?php if ($event_price) : ?>
                    <span class="badge" style="padding: 12px 20px; font-size: 16px;">
                        <span class="dashicons dashicons-tickets-alt" style="width: 20px; height: 20px;"></span>
                        £<?php echo esc_html(number_format($event_price / 100, 2)); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Event Content -->
            <div class="entry-content" style="font-size: 18px; line-height: 1.8; color: #3c3c3c; margin-bottom: 48px;">
                <?php the_content(); ?>
            </div>

            <!-- Booking Section -->
            <div class="card" style="background-color: #f4f1ea; padding: 48px; border-radius: 12px; margin-bottom: 48px;">
                <h2 style="text-align: center; margin-bottom: 32px; font-size: 32px; color: #2c3e30;">
                    <?php esc_html_e('Book Your Place', 'ivuko'); ?>
                </h2>

                <?php
                // Include booking form
                get_template_part('template-parts/booking-form');
                ?>
            </div>

        </div>
    </section>

    <!-- Related Events -->
    <?php
    $related_args = array(
        'post_type'      => 'event',
        'posts_per_page' => 3,
        'post__not_in'   => array(get_the_ID()),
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
    $related_query = new WP_Query($related_args);

    if ($related_query->have_posts()) :
    ?>
    <section class="section section-alt">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php esc_html_e('More Events', 'ivuko'); ?></h2>
            </div>

            <div class="grid grid-3">
                <?php
                while ($related_query->have_posts()) :
                    $related_query->the_post();
                    $rel_event_date = get_post_meta(get_the_ID(), '_ivuko_event_date', true);
                ?>
                    <div class="card hover-elevate">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('ivuko-venue-medium', array('class' => 'card-image')); ?>
                            </a>
                        <?php endif; ?>

                        <div class="card-content">
                            <?php if ($rel_event_date) : ?>
                                <div class="section-label" style="font-size: 12px; margin-bottom: 12px;">
                                    <?php echo esc_html(date_i18n('F j', strtotime($rel_event_date))); ?>
                                </div>
                            <?php endif; ?>

                            <h3 class="card-title" style="font-size: 20px;">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>

                            <p class="card-description" style="font-size: 14px;">
                                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary" style="width: 100%;">
                                <?php esc_html_e('View Event', 'ivuko'); ?>
                            </a>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php
endwhile;
get_footer();
