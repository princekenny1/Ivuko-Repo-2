<?php
/**
 * The template for displaying Event Archive
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="section" style="padding-top: 120px; background-color: var(--color-background);">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title" style="font-size: 48px; margin-bottom: 16px;">
                    <?php esc_html_e('Upcoming Events', 'ivuko'); ?>
                </h1>
                <p class="section-description" style="font-size: 20px; max-width: 700px; margin-left: auto; margin-right: auto;">
                    <?php esc_html_e('Experience the best of our organic farm through our seasonal feasts and workshops.', 'ivuko'); ?>
                </p>
            </div>

            <?php if (have_posts()) : ?>
                <div class="grid grid-1" style="gap: 48px; max-width: 900px; margin: 0 auto;">
                    <?php
                    while (have_posts()) :
                        the_post();
                        $event_date = get_post_meta(get_the_ID(), '_ivuko_event_date', true);
                        $event_price = get_post_meta(get_the_ID(), '_ivuko_event_price', true);
                        $event_location = get_post_meta(get_the_ID(), '_ivuko_event_location', true);
                        $event_category = get_post_meta(get_the_ID(), '_ivuko_event_category', true);
                    ?>
                        <article class="card hover-elevate" style="display: flex; flex-direction: row; overflow: hidden; height: auto;">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" style="flex: 0 0 33%; height: auto; min-height: 300px;">
                                    <?php the_post_thumbnail('ivuko-venue-large', array(
                                        'class' => 'card-image',
                                        'style' => 'width: 100%; height: 100%; object-fit: cover;'
                                    )); ?>
                                </a>
                            <?php endif; ?>

                            <div class="card-content" style="flex: 1; padding: 32px;">
                                <div class="badge-group">
                                    <?php if ($event_date) : ?>
                                        <span class="badge">
                                            <span class="dashicons dashicons-calendar-alt" style="width: 16px; height: 16px;"></span>
                                            <?php echo esc_html(date_i18n('l, j F Y', strtotime($event_date))); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($event_location) : ?>
                                        <span class="badge">
                                            <span class="dashicons dashicons-location" style="width: 16px; height: 16px;"></span>
                                            <?php echo esc_html($event_location); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($event_price) : ?>
                                        <span class="badge">
                                            <span class="dashicons dashicons-tickets-alt" style="width: 16px; height: 16px;"></span>
                                            £<?php echo esc_html(number_format($event_price / 100, 2)); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="card-title" style="font-size: 32px; color: #2c3e30; margin-bottom: 16px;">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>

                                <p class="card-description" style="font-size: 18px; line-height: 1.6; margin-bottom: 24px;">
                                    <?php echo wp_trim_words(get_the_excerpt(), 30); ?>
                                </p>

                                <a href="<?php the_permalink(); ?>" class="btn btn-primary" style="background-color: #4a5d4e;">
                                    <?php esc_html_e('Book Tickets', 'ivuko'); ?>
                                </a>
                            </div>
                        </article>

                    <?php endwhile; ?>
                </div>

                <?php
                // Pagination
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('← Previous', 'ivuko'),
                    'next_text' => __('Next →', 'ivuko'),
                ));
                ?>

            <?php else : ?>
                <div class="text-center" style="padding: 64px 0;">
                    <p style="font-size: 20px; color: #5c5c5c;">
                        <?php esc_html_e('No upcoming events at the moment. Check back soon!', 'ivuko'); ?>
                    </p>
                </div>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php
get_footer();
