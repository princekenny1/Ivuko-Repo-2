<?php
/**
 * Template Name: Weddings
 * Description: Weddings page with inquiry form
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Weddings Hero -->
    <section class="hero" style="height: 60vh; min-height: 400px;">
        <div class="hero-background" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&q=80');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 64px;">
                <?php echo esc_html(get_theme_mod('ivuko_weddings_title', 'Weddings at Ivuko')); ?>
            </h1>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="section">
        <div class="container" style="max-width: 900px; text-align: center;">
            <h2 class="section-title" style="font-size: 40px; color: #2c3e30; margin-bottom: 24px;">
                <?php echo esc_html(get_theme_mod('ivuko_weddings_heading', 'A unique setting for your celebration')); ?>
            </h2>
            <p class="section-description" style="font-size: 18px; line-height: 1.7;">
                <?php echo esc_html(get_theme_mod('ivuko_weddings_description', 'Ivuko Farm offers a beautiful, rustic setting for weddings. Our restored barns and atmospheric courtyard provide the perfect backdrop for your special day, combined with incredible food sourced right from our organic farm.')); ?>
            </p>
        </div>
    </section>

    <!-- Inquiry Form Section -->
    <section class="section" style="background-color: var(--color-background); padding-bottom: 96px;">
        <div class="container" style="max-width: 900px;">
            <div class="card" style="border: none; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); overflow: visible;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; min-height: 500px;">

                    <!-- Left Column - Features -->
                    <div style="background-color: #4a5d4e; padding: 48px; color: white; display: flex; flex-direction: column; justify-content: center;">
                        <h3 style="font-size: 28px; margin-bottom: 24px; font-family: Georgia, serif;">
                            <?php esc_html_e('Enquire Now', 'ivuko'); ?>
                        </h3>
                        <p style="margin-bottom: 32px; opacity: 0.9; line-height: 1.6;">
                            <?php esc_html_e('Interested in hosting your wedding here? Fill out the form and our events team will be in touch.', 'ivuko'); ?>
                        </p>
                        <div style="display: flex; flex-direction: column; gap: 16px; font-size: 14px;">
                            <p style="margin: 0; display: flex; align-items: center;">
                                <span style="margin-right: 8px;">•</span>
                                <?php esc_html_e('Capacity for up to 120 guests', 'ivuko'); ?>
                            </p>
                            <p style="margin: 0; display: flex; align-items: center;">
                                <span style="margin-right: 8px;">•</span>
                                <?php esc_html_e('On-site accommodation', 'ivuko'); ?>
                            </p>
                            <p style="margin: 0; display: flex; align-items: center;">
                                <span style="margin-right: 8px;">•</span>
                                <?php esc_html_e('Award-winning organic catering', 'ivuko'); ?>
                            </p>
                            <p style="margin: 0; display: flex; align-items: center;">
                                <span style="margin-right: 8px;">•</span>
                                <?php esc_html_e('Exclusive venue hire', 'ivuko'); ?>
                            </p>
                            <p style="margin: 0; display: flex; align-items: center;">
                                <span style="margin-right: 8px;">•</span>
                                <?php esc_html_e('Beautiful rural setting', 'ivuko'); ?>
                            </p>
                        </div>
                    </div>

                    <!-- Right Column - Form -->
                    <div style="padding: 48px; background-color: white;">
                        <?php get_template_part('template-parts/inquiry-form'); ?>
                    </div>

                </div>

                <!-- Mobile Responsive Styles -->
                <style>
                    @media (max-width: 768px) {
                        .card > div {
                            grid-template-columns: 1fr !important;
                        }
                    }
                </style>
            </div>
        </div>
    </section>

    <!-- Venue Features (Optional - Can be populated from customizer) -->
    <?php if (get_theme_mod('ivuko_weddings_show_gallery', false)) : ?>
    <section class="section section-alt">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php esc_html_e('Our Spaces', 'ivuko'); ?></h2>
            </div>
            <!-- Add gallery here if needed -->
        </div>
    </section>
    <?php endif; ?>

</main>

<?php
get_footer();
