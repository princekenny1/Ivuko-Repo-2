<?php
/**
 * Template part for displaying posts
 *
 * @package Ivuko
 * @since 1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('large'); ?>
            </a>
        </div>
    <?php endif; ?>

    <header class="entry-header">
        <?php
        if (is_singular()) :
            the_title('<h1 class="entry-title">', '</h1>');
        else :
            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
        endif;
        ?>

        <div class="entry-meta">
            <?php
            ivuko_posted_on();
            echo ' ';
            ivuko_posted_by();
            ?>
        </div>
    </header>

    <div class="entry-content">
        <?php
        if (is_singular()) :
            the_content();
        else :
            the_excerpt();
            ?>
            <p class="read-more">
                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                    <?php esc_html_e('Read More', 'ivuko'); ?>
                </a>
            </p>
            <?php
        endif;

        wp_link_pages(array(
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'ivuko'),
            'after'  => '</div>',
        ));
        ?>
    </div>

    <?php if (is_singular()) : ?>
        <footer class="entry-footer">
            <?php ivuko_categories(); ?>
        </footer>
    <?php endif; ?>

</article>
