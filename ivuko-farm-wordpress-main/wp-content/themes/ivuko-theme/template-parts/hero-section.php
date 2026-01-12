<?php
/**
 * Template part for displaying hero section
 *
 * @package Ivuko
 * @since 1.0.0
 */

// Get customizer options
$hero_title = get_theme_mod('ivuko_hero_title', 'Ivuko Farm');
$hero_subtitle = get_theme_mod('ivuko_hero_subtitle', 'A place for feasts and seasonal events in the heart of Rwanda.');
$hero_image = get_theme_mod('ivuko_hero_image', get_template_directory_uri() . '/assets/images/View1_farmtrees.jpg');
$hero_cta_primary_text = get_theme_mod('ivuko_hero_cta_primary_text', 'Upcoming Feasts');
$hero_cta_primary_link = get_theme_mod('ivuko_hero_cta_primary_link', '/events');
?>

<section class="hero">
    <div class="hero-background" style="background-image: url('<?php echo esc_url($hero_image); ?>');"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title"><?php echo esc_html($hero_title); ?></h1>
        <p class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
        <div class="hero-cta">
            <?php if ($hero_cta_primary_text && $hero_cta_primary_link) : ?>
                <a href="<?php echo esc_url($hero_cta_primary_link); ?>" class="btn btn-primary btn-lg">
                    <?php echo esc_html($hero_cta_primary_text); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
