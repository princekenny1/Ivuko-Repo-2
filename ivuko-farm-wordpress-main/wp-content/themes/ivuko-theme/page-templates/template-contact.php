<?php
/**
 * Template Name: Contact
 * Description: Contact page with map, information, and form
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();
?>

<style>
    .contact-page-wrapper {
        position: relative;
        min-height: 100vh;
    }

    .contact-page-wrapper::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/ivuko-logo.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        opacity: 0.08;
        z-index: -1;
    }
</style>

<main id="primary" class="site-main contact-page-wrapper">

    <!-- Contact Hero -->
    <section class="section" style="padding-top: 120px; padding-bottom: 80px; background-color: transparent;">
        <div class="container" style="max-width: 900px; text-align: center;">
            <h1 class="section-title" style="font-size: 56px; margin-bottom: 24px; font-family: Georgia, serif; color: #2c3e30;">
                <?php esc_html_e('Get In Touch', 'ivuko'); ?>
            </h1>
            <p class="section-description" style="font-size: 20px; line-height: 1.7; color: #5c5c5c;">
                <?php esc_html_e('Whether you\'re interested in attending, visiting an event, or just have a question, we\'d love to hear from you.', 'ivuko'); ?>
            </p>
        </div>
    </section>

    <!-- Map Section -->
    <section style="margin-bottom: 80px;">
        <div class="container">
            <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); height: 450px;">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3989.7601234567!2d29.8427778!3d-1.9871111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMcKwNTknMTMuNiJTIDI5wrA1MCczNC4wIkU!5e0!3m2!1sen!2s!4v1234567890123!5m2!1sen!2s"
                    width="100%"
                    height="450"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Ivuko Farm Location">
                </iframe>
            </div>
        </div>
    </section>

    <!-- Contact Information Grid -->
    <section class="section" style="background-color: rgba(244, 241, 234, 0.95); padding: 80px 0;">
        <div class="container">
            <div class="grid grid-3" style="gap: 48px;">

                <!-- Phone -->
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-phone" style="font-size: 32px; color: white; width: 32px; height: 32px;"></span>
                    </div>
                    <h3 style="font-size: 20px; margin-bottom: 12px; color: #2c3e30; font-family: Georgia, serif;">
                        <?php esc_html_e('Call Us', 'ivuko'); ?>
                    </h3>
                    <p style="color: #5c5c5c; margin-bottom: 8px;">
                        <?php esc_html_e('Monday - Friday, 9am - 5pm', 'ivuko'); ?>
                    </p>
                    <a href="tel:+250788123456" style="font-size: 18px; color: #4a5d4e; font-weight: 500; text-decoration: none;">
                        +250 000 000 000
                    </a>
                </div>

                <!-- Email -->
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-email-alt" style="font-size: 32px; color: white; width: 32px; height: 32px;"></span>
                    </div>
                    <h3 style="font-size: 20px; margin-bottom: 12px; color: #2c3e30; font-family: Georgia, serif;">
                        <?php esc_html_e('Email Us', 'ivuko'); ?>
                    </h3>
                    <p style="color: #5c5c5c; margin-bottom: 8px;">
                        <?php esc_html_e('We\'ll respond within 24 hours', 'ivuko'); ?>
                    </p>
                    <a href="mailto:info@ivuko.rw" style="font-size: 18px; color: #4a5d4e; font-weight: 500; text-decoration: none;">
                        info@ivuko.rw
                    </a>
                </div>

                <!-- Visit -->
                <div style="text-align: center;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 24px; background-color: #4a5d4e; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <span class="dashicons dashicons-location-alt" style="font-size: 32px; color: white; width: 32px; height: 32px;"></span>
                    </div>
                    <h3 style="font-size: 20px; margin-bottom: 12px; color: #2c3e30; font-family: Georgia, serif;">
                        <?php esc_html_e('Visit Us', 'ivuko'); ?>
                    </h3>
                    <p style="color: #5c5c5c; line-height: 1.6;">
                        Ivuko Farm<br>
                        Rutobwe, Rwanda<br>
                        1°59'13.6"S 29°50'34.0"E
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section" style="padding: 80px 0; background-color: rgba(253, 251, 247, 0.9);">
        <div class="container" style="max-width: 800px;">

            <div style="text-align: center; margin-bottom: 48px;">
                <h2 style="font-size: 40px; margin-bottom: 16px; color: #2c3e30; font-family: Georgia, serif;">
                    <?php esc_html_e('Send Us a Message', 'ivuko'); ?>
                </h2>
                <p style="font-size: 18px; color: #5c5c5c;">
                    <?php esc_html_e('Fill out the form below and we\'ll get back to you as soon as possible.', 'ivuko'); ?>
                </p>
            </div>

            <div class="card" style="padding: 56px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08); background-color: white;">
                <form id="inquiry-form" class="inquiry-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                    <?php wp_nonce_field('ivuko_inquiry_nonce', 'inquiry_nonce'); ?>
                    <input type="hidden" name="action" value="ivuko_submit_inquiry">
                    <input type="hidden" name="inquiry_type" value="general">

                    <div class="two-column" style="gap: 24px; margin-bottom: 24px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="inquiry_name" class="form-label" style="font-size: 14px; font-weight: 600; color: #2c3e30; margin-bottom: 8px; display: block;">
                                <?php esc_html_e('Your Name', 'ivuko'); ?> <span style="color: #dc2626;">*</span>
                            </label>
                            <input
                                type="text"
                                id="inquiry_name"
                                name="inquiry_name"
                                class="form-input"
                                style="width: 100%; padding: 14px 16px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 16px; transition: border-color 0.2s;"
                                required>
                        </div>

                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="inquiry_email" class="form-label" style="font-size: 14px; font-weight: 600; color: #2c3e30; margin-bottom: 8px; display: block;">
                                <?php esc_html_e('Email Address', 'ivuko'); ?> <span style="color: #dc2626;">*</span>
                            </label>
                            <input
                                type="email"
                                id="inquiry_email"
                                name="inquiry_email"
                                class="form-input"
                                style="width: 100%; padding: 14px 16px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 16px; transition: border-color 0.2s;"
                                required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="inquiry_phone" class="form-label" style="font-size: 14px; font-weight: 600; color: #2c3e30; margin-bottom: 8px; display: block;">
                            <?php esc_html_e('Phone Number', 'ivuko'); ?> <span style="color: #999; font-weight: 400;">(<?php esc_html_e('Optional', 'ivuko'); ?>)</span>
                        </label>
                        <input
                            type="tel"
                            id="inquiry_phone"
                            name="inquiry_phone"
                            class="form-input"
                            style="width: 100%; padding: 14px 16px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 16px; transition: border-color 0.2s;">
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label for="inquiry_message" class="form-label" style="font-size: 14px; font-weight: 600; color: #2c3e30; margin-bottom: 8px; display: block;">
                            <?php esc_html_e('Your Message', 'ivuko'); ?> <span style="color: #dc2626;">*</span>
                        </label>
                        <textarea
                            id="inquiry_message"
                            name="inquiry_message"
                            class="form-textarea"
                            rows="6"
                            style="width: 100%; padding: 14px 16px; border: 2px solid #e5e5e5; border-radius: 8px; font-size: 16px; resize: vertical; transition: border-color 0.2s; font-family: inherit;"
                            required></textarea>
                    </div>

                    <div id="inquiry-response" style="margin-bottom: 16px;"></div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-lg"
                        style="width: 100%; background-color: #4a5d4e; padding: 16px 32px; font-size: 18px; border-radius: 8px; cursor: pointer; transition: background-color 0.2s;">
                        <?php esc_html_e('Send Message', 'ivuko'); ?>
                    </button>
                </form>

                <script>
                jQuery(document).ready(function($) {
                    // Form input focus styling
                    $('.form-input, .form-textarea').on('focus', function() {
                        $(this).css('border-color', '#4a5d4e');
                    }).on('blur', function() {
                        $(this).css('border-color', '#e5e5e5');
                    });

                    // Form submission
                    $('#inquiry-form').on('submit', function(e) {
                        e.preventDefault();
                        var $form = $(this);
                        var $button = $form.find('button[type="submit"]');
                        var $response = $('#inquiry-response');
                        var originalButtonText = $button.html();

                        $button.prop('disabled', true).html('<?php esc_html_e('Sending...', 'ivuko'); ?>');
                        $response.html('');

                        $.ajax({
                            url: $form.attr('action'),
                            type: 'POST',
                            data: $form.serialize(),
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    $response.html('<div style="background-color: #d1fae5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 16px;"><strong>Success!</strong> ' + response.data.message + '</div>');
                                    $form[0].reset();
                                } else {
                                    $response.html('<div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px;"><strong>Error:</strong> ' + response.data.message + '</div>');
                                }
                            },
                            error: function() {
                                $response.html('<div style="background-color: #fee2e2; color: #991b1b; padding: 16px; border-radius: 8px;"><?php esc_html_e('An error occurred. Please try again.', 'ivuko'); ?></div>');
                            },
                            complete: function() {
                                $button.prop('disabled', false).html(originalButtonText);
                            }
                        });
                    });
                });
                </script>
            </div>
        </div>
    </section>

    <!-- Social & Additional Info -->
    <section class="section section-alt" style="background-color: #4a5d4e; color: white; text-align: center; padding: 60px 0;">
        <div class="container" style="max-width: 700px;">
            <h3 style="font-size: 28px; margin-bottom: 16px; font-family: Georgia, serif;">
                <?php esc_html_e('Follow Our Journey', 'ivuko'); ?>
            </h3>
            <p style="font-size: 18px; margin-bottom: 32px; opacity: 0.95;">
                <?php esc_html_e('Stay up to date with our latest events, farm news, and seasonal offerings.', 'ivuko'); ?>
            </p>
            <div style="display: flex; gap: 24px; justify-content: center; font-size: 32px;">
                <a href="https://www.instagram.com/ivukohospitality?igsh=b25yYmJnbzRhemly" target="_blank" rel="noopener" style="color: white; transition: opacity 0.2s;" aria-label="Instagram">
                    <span class="dashicons dashicons-instagram" style="width: 40px; height: 40px; font-size: 40px;"></span>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
