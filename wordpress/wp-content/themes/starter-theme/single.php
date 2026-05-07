<?php
/**
 * The template for displaying single posts.
 *
 * @package StarterTheme
 */

get_header(); ?>

<section class="content-area content-area--single">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('post-single'); ?>>
            <header class="post-single__header">
                <h1 class="post-single__title"><?php the_title(); ?></h1>
                <p class="post-single__meta">
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <?php echo esc_html(get_the_date()); ?>
                    </time>
                    &middot;
                    <?php the_author(); ?>
                    &middot;
                    <?php
                    $cats = get_the_category_list(', ');
                    if ($cats) {
                        echo wp_kses_post($cats);
                    }
                    ?>
                </p>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <figure class="post-single__thumb">
                    <?php the_post_thumbnail('large'); ?>
                </figure>
            <?php endif; ?>

            <div class="post-single__content">
                <?php the_content(); ?>
                <?php
                wp_link_pages([
                    'before' => '<nav class="post-pagination">' . esc_html__('Pages:', 'starter-theme'),
                    'after'  => '</nav>',
                ]);
                ?>
            </div>

            <footer class="post-single__footer">
                <?php
                $tags = get_the_tag_list('<ul class="post-tags"><li>', '</li><li>', '</li></ul>');
                if ($tags) {
                    echo wp_kses_post($tags);
                }
                ?>
            </footer>
        </article>

        <?php
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>
    <?php endwhile; ?>
</section>

<?php get_footer(); ?>
