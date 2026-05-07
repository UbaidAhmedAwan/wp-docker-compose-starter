<?php
/**
 * The template for displaying static pages.
 *
 * @package StarterTheme
 */

get_header(); ?>

<section class="content-area content-area--page">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('page-single'); ?>>
            <header class="page-single__header">
                <h1 class="page-single__title"><?php the_title(); ?></h1>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <figure class="page-single__thumb">
                    <?php the_post_thumbnail('large'); ?>
                </figure>
            <?php endif; ?>

            <div class="page-single__content">
                <?php the_content(); ?>
                <?php
                wp_link_pages([
                    'before' => '<nav class="page-pagination">' . esc_html__('Pages:', 'starter-theme'),
                    'after'  => '</nav>',
                ]);
                ?>
            </div>
        </article>

        <?php
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>
    <?php endwhile; ?>
</section>

<?php get_footer(); ?>
