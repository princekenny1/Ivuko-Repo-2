<?php
/**
 * Template part for displaying booking form
 *
 * @package Ivuko
 * @since 1.0.0
 */
?>

<form id="booking-form" class="booking-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
    <?php wp_nonce_field('ivuko_booking_nonce', 'booking_nonce'); ?>
    <input type="hidden" name="action" value="ivuko_submit_booking">
    <input type="hidden" name="event_id" value="<?php echo esc_attr(get_the_ID()); ?>">

    <div class="form-group">
        <label for="booking_name" class="form-label">
            <?php esc_html_e('Your Name', 'ivuko'); ?> <span style="color: #dc2626;">*</span>
        </label>
        <input type="text" id="booking_name" name="booking_name" class="form-input" required>
    </div>

    <div class="form-group">
        <label for="booking_email" class="form-label">
            <?php esc_html_e('Email Address', 'ivuko'); ?> <span style="color: #dc2626;">*</span>
        </label>
        <input type="email" id="booking_email" name="booking_email" class="form-input" required>
    </div>

    <div class="form-group">
        <label for="booking_guests" class="form-label">
            <?php esc_html_e('Number of Guests', 'ivuko'); ?> <span style="color: #dc2626;">*</span>
        </label>
        <input type="number" id="booking_guests" name="booking_guests" class="form-input" min="1" max="50" value="2" required>
    </div>

    <div class="form-group">
        <label for="booking_message" class="form-label">
            <?php esc_html_e('Additional Message (Optional)', 'ivuko'); ?>
        </label>
        <textarea id="booking_message" name="booking_message" class="form-textarea" rows="4"></textarea>
    </div>

    <div id="booking-response" style="margin-bottom: 16px;"></div>

    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; background-color: #4a5d4e;">
        <?php esc_html_e('Submit Booking Request', 'ivuko'); ?>
    </button>

    <p style="text-align: center; margin-top: 16px; font-size: 14px; color: #999;">
        <?php esc_html_e('We will confirm your booking via email within 24 hours.', 'ivuko'); ?>
    </p>
</form>

<script>
jQuery(document).ready(function($) {
    $('#booking-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $button = $form.find('button[type="submit"]');
        var $response = $('#booking-response');
        var originalButtonText = $button.html();

        // Disable button and show loading
        $button.prop('disabled', true).html('<?php esc_html_e('Sending...', 'ivuko'); ?>');
        $response.html('');

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $response.html('<div class="form-success">' + response.data.message + '</div>');
                    $form[0].reset();
                } else {
                    $response.html('<div class="form-error" style="background-color: #fee; color: #c00; padding: 16px; border-radius: 4px;">' + response.data.message + '</div>');
                }
            },
            error: function() {
                $response.html('<div class="form-error" style="background-color: #fee; color: #c00; padding: 16px; border-radius: 4px;"><?php esc_html_e('An error occurred. Please try again.', 'ivuko'); ?></div>');
            },
            complete: function() {
                $button.prop('disabled', false).html(originalButtonText);
            }
        });
    });
});
</script>
