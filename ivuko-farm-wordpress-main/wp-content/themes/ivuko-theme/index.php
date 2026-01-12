<?php
/**
 * The main template file
 *
 * @package Ivuko
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">

        <?php
        if (have_posts()) :

            if (is_home() && !is_front_page()) :
                ?>
                <header class="page-header">
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                </header>
                <?php
            endif;

            // Start the Loop
            while (have_posts()) :
                the_post();

                get_template_part('template-parts/content', get_post_type());

            endwhile;

            // Pagination
            the_posts_navigation(array(
                'prev_text' => __('&larr; Older posts', 'ivuko'),
                'next_text' => __('Newer posts &rarr;', 'ivuko'),
            ));

        else :

            get_template_part('template-parts/content', 'none');

        endif;
        ?>

    </div>
</main>

<?php
get_sidebar();
get_footer();
