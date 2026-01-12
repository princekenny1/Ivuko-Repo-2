<?php
/**
 * The footer template
 *
 * @package Ivuko
 * @since 1.0.0
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer">

        <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') || is_active_sidebar('footer-4')) : ?>
        <div class="footer-widgets">
            <div class="container">
                <div class="footer-widgets-grid">
                    <?php for ($i = 1; $i <= 4; $i++) : ?>
                        <?php if (is_active_sidebar('footer-' . $i)) : ?>
                            <div class="footer-column footer-column-<?php echo $i; ?>">
                                <?php dynamic_sidebar('footer-' . $i); ?>
                            </div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="site-info" style="background-color: #3d4d40; color: rgba(255, 255, 255, 0.8); padding: 24px 0;">
            <div class="container">
                <div class="site-info-inner" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div class="copyright" style="color: rgba(255, 255, 255, 0.8);">
                        &copy; <?php echo date('Y'); ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" style="color: white; text-decoration: none;">
                            <?php bloginfo('name'); ?>
                        </a>
                        <?php esc_html_e('- All rights reserved', 'ivuko'); ?>
                    </div>

                    <!-- Instagram Icon -->
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <?php
                        if (has_nav_menu('footer')) {
                            wp_nav_menu(array(
                                'theme_location' => 'footer',
                                'menu_id'        => 'footer-menu',
                                'container'      => 'nav',
                                'container_class' => 'footer-navigation',
                                'depth'          => 1,
                                'fallback_cb'    => false,
                            ));
                        }
                        ?>
                        <a href="https://www.instagram.com/ivukohospitality?igsh=b25yYmJnbzRhemly" target="_blank" rel="noopener" style="color: white; transition: opacity 0.2s; display: flex; align-items: center;" aria-label="Instagram">
                            <span class="dashicons dashicons-instagram" style="width: 24px; height: 24px; font-size: 24px;"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
