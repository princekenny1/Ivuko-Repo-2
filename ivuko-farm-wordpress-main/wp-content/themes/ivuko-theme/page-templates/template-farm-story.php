<?php
/**
 * Template Name: Farm Story
 * Description: Farm story page with history and values
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Farm Story Hero -->
    <section class="hero" style="height: 60vh; min-height: 400px;">
        <div class="hero-background" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/View2_kidsonfarm.jpg');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 64px;">
                <?php echo esc_html(get_theme_mod('ivuko_farm_story_title', 'Our Story')); ?>
            </h1>
            <p class="hero-subtitle" style="font-size: 24px; max-width: 600px; margin: 0 auto;">
                <?php echo esc_html(get_theme_mod('ivuko_farm_story_subtitle', 'A passion for organic farming and community')); ?>
            </p>
        </div>
    </section>

    <!-- Main Story Section -->
    <section class="section">
        <div class="container" style="max-width: 900px;">
            <div style="text-align: center; margin-bottom: 48px;">
                <h2 class="section-title" style="font-size: 40px; margin-bottom: 24px;">
                    <?php echo esc_html(get_theme_mod('ivuko_farm_heading', 'The Journey of Ivuko Farm')); ?>
                </h2>
                <p class="section-description" style="font-size: 18px; line-height: 1.7; color: #3c3c3c;">
                    <?php echo esc_html(get_theme_mod('ivuko_farm_intro', 'For over three decades, Ivuko Farm has been a beacon of organic farming excellence in Rwanda. What started as a small family venture has grown into an award-winning organic farm and event venue, while staying true to our core values of sustainability, community, and exceptional quality.')); ?>
                </p>
            </div>

            <!-- Story Timeline -->
            <div style="display: flex; flex-direction: column; gap: 64px; margin-top: 64px;">

                <!-- Timeline Item 1 -->
                <div class="two-column" style="gap: 48px; align-items: center;">
                    <div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/individuals_lookover_farm.jpg"
                             alt="Farm beginnings"
                             style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                    </div>
                    <div>
                        <div style="color: #4a5d4e; font-family: var(--font-secondary); font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
                            <?php esc_html_e('The Beginning', 'ivuko'); ?>
                        </div>
                        <h3 style="font-size: 32px; margin-bottom: 16px; color: #2c3e30;">
                            <?php echo esc_html(get_theme_mod('ivuko_story_1_title', 'Rooted in Passion')); ?>
                        </h3>
                        <p style="font-size: 16px; line-height: 1.7; color: #3c3c3c;">
                            <?php echo esc_html(get_theme_mod('ivuko_story_1_text', 'Ivuko Farm began with a simple dream: to create a working organic farm that would nourish both the land and the community. Our founders saw the potential in these historic Rwandan fields and barns, and set about transforming them into a thriving organic operation.')); ?>
                        </p>
                    </div>
                </div>

                <!-- Timeline Item 2 -->
                <div class="two-column" style="gap: 48px; align-items: center; direction: rtl;">
                    <div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/individual_fruit_pineapple.jpg"
                             alt="Organic farming"
                             style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                    </div>
                    <div style="direction: ltr;">
                        <div style="color: #4a5d4e; font-family: var(--font-secondary); font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
                            <?php esc_html_e('Growing Organic', 'ivuko'); ?>
                        </div>
                        <h3 style="font-size: 32px; margin-bottom: 16px; color: #2c3e30;">
                            <?php echo esc_html(get_theme_mod('ivuko_story_2_title', 'Award-Winning Quality')); ?>
                        </h3>
                        <p style="font-size: 16px; line-height: 1.7; color: #3c3c3c;">
                            <?php echo esc_html(get_theme_mod('ivuko_story_2_text', 'Our commitment to organic principles earned us Soil Association certification and numerous awards for our produce. Today, we supply some of Cornwall\'s finest restaurants and markets with vegetables, herbs, and meat raised to the highest organic standards.')); ?>
                        </p>
                    </div>
                </div>

                <!-- Timeline Item 3 -->
                <div class="two-column" style="gap: 48px; align-items: center;">
                    <div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/community_craft1.jpg"
                             alt="Event venue"
                             style="width: 100%; height: 400px; object-fit: cover; border-radius: 8px;">
                    </div>
                    <div>
                        <div style="color: #4a5d4e; font-family: var(--font-secondary); font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
                            <?php esc_html_e('Sharing Our Space', 'ivuko'); ?>
                        </div>
                        <h3 style="font-size: 32px; margin-bottom: 16px; color: #2c3e30;">
                            <?php echo esc_html(get_theme_mod('ivuko_story_3_title', 'Opening to the Community')); ?>
                        </h3>
                        <p style="font-size: 16px; line-height: 1.7; color: #3c3c3c;">
                            <?php echo esc_html(get_theme_mod('ivuko_story_3_text', 'As our farm flourished, we wanted to share this special place with others. We carefully restored our historic barns and opened our doors for weddings, events, and workshops. Now, people can experience the magic of farm life while celebrating their most important moments.')); ?>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section section-alt" style="background-color: #f4f1ea;">
        <div class="container" style="max-width: 1200px;">
            <div class="section-header" style="text-align: center; margin-bottom: 48px;">
                <h2 class="section-title" style="font-size: 40px; color: #2c3e30;">
                    <?php esc_html_e('Our Values', 'ivuko'); ?>
                </h2>
                <p class="section-description" style="max-width: 700px; margin: 16px auto 0;">
                    <?php esc_html_e('The principles that guide everything we do', 'ivuko'); ?>
                </p>
            </div>

            <div class="grid grid-3" style="gap: 32px;">

                <!-- Value 1 -->
                <div class="card" style="padding: 40px; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 36px; color: white;">🌱</span>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: #2c3e30;">
                        <?php esc_html_e('Organic Excellence', 'ivuko'); ?>
                    </h3>
                    <p style="color: #3c3c3c; line-height: 1.6;">
                        <?php esc_html_e('Every crop we grow and animal we raise follows strict organic principles, ensuring the health of our land for generations to come.', 'ivuko'); ?>
                    </p>
                </div>

                <!-- Value 2 -->
                <div class="card" style="padding: 40px; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 36px; color: white;">🤝</span>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: #2c3e30;">
                        <?php esc_html_e('Community First', 'ivuko'); ?>
                    </h3>
                    <p style="color: #3c3c3c; line-height: 1.6;">
                        <?php esc_html_e('We believe in supporting our local community through employment, education, and creating spaces where people can connect.', 'ivuko'); ?>
                    </p>
                </div>

                <!-- Value 3 -->
                <div class="card" style="padding: 40px; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 36px; color: white;">♻️</span>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: #2c3e30;">
                        <?php esc_html_e('Sustainability', 'ivuko'); ?>
                    </h3>
                    <p style="color: #3c3c3c; line-height: 1.6;">
                        <?php esc_html_e('From renewable energy to zero-waste practices, we work every day to minimize our environmental footprint and protect our planet.', 'ivuko'); ?>
                    </p>
                </div>

                <!-- Value 4 -->
                <div class="card" style="padding: 40px; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 36px; color: white;">✨</span>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: #2c3e30;">
                        <?php esc_html_e('Exceptional Quality', 'ivuko'); ?>
                    </h3>
                    <p style="color: #3c3c3c; line-height: 1.6;">
                        <?php esc_html_e('Whether it\'s the vegetables on your plate or the venue for your wedding, we never compromise on quality and attention to detail.', 'ivuko'); ?>
                    </p>
                </div>

                <!-- Value 5 -->
                <div class="card" style="padding: 40px; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 36px; color: white;">🌾</span>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: #2c3e30;">
                        <?php esc_html_e('Heritage & Craft', 'ivuko'); ?>
                    </h3>
                    <p style="color: #3c3c3c; line-height: 1.6;">
                        <?php esc_html_e('We honor traditional farming methods while embracing innovation, preserving Cornwall\'s agricultural heritage for the future.', 'ivuko'); ?>
                    </p>
                </div>

                <!-- Value 6 -->
                <div class="card" style="padding: 40px; text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 36px; color: white;">❤️</span>
                    </div>
                    <h3 style="font-size: 24px; margin-bottom: 16px; color: #2c3e30;">
                        <?php esc_html_e('Passion & Care', 'ivuko'); ?>
                    </h3>
                    <p style="color: #3c3c3c; line-height: 1.6;">
                        <?php esc_html_e('Every seed planted, every event hosted, and every guest welcomed receives our full dedication and heartfelt care.', 'ivuko'); ?>
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section" style="background-color: #4a5d4e; color: white; text-align: center;">
        <div class="container" style="max-width: 800px;">
            <h2 style="font-size: 40px; margin-bottom: 24px; font-family: Georgia, serif;">
                <?php esc_html_e('Visit Us', 'ivuko'); ?>
            </h2>
            <p style="font-size: 18px; line-height: 1.7; margin-bottom: 32px; opacity: 0.95;">
                <?php esc_html_e('Experience Ivuko Farm for yourself. Whether you\'re interested in our organic produce, looking for the perfect wedding venue, or want to attend one of our events, we\'d love to welcome you.', 'ivuko'); ?>
            </p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url(home_url('/events')); ?>" class="btn btn-outline" style="border-color: white; color: white;">
                    <?php esc_html_e('View Events', 'ivuko'); ?>
                </a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn" style="background-color: white; color: #4a5d4e;">
                    <?php esc_html_e('Get In Touch', 'ivuko'); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Mobile Responsive Styles -->
    <style>
        @media (max-width: 768px) {
            .two-column {
                grid-template-columns: 1fr !important;
            }

            .two-column[style*="direction: rtl"] {
                direction: ltr !important;
            }

            .hero-title {
                font-size: 36px !important;
            }

            .hero-subtitle {
                font-size: 18px !important;
            }

            .section-title {
                font-size: 28px !important;
            }
        }
    </style>

</main>

<?php
get_footer();
