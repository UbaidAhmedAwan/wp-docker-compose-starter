<?php
/**
 * The main template — used as a fallback when no more specific template matches.
 *
 * @package StarterTheme
 */

get_header(); ?>

<section class="content-area">
    <?php if (is_front_page() && !is_home()) : ?>
        <article class="hero">
            <h1 class="hero__title"><?php bloginfo('name'); ?></h1>
            <?php if ($desc = get_bloginfo('description', 'display')) : ?>
                <p class="hero__lede"><?php echo esc_html($desc); ?></p>
            <?php endif; ?>
            <p class="hero__cta">
                <a class="button" href="<?php echo esc_url(home_url('/blog')); ?>">
                    <?php esc_html_e('Read the blog', 'starter-theme'); ?>
                </a>
            </p>
        </article>
    <?php endif; ?>

    <?php if (have_posts()) : ?>
        <div class="post-list">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                    <header class="post-card__header">
                        <h2 class="post-card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="post-card__meta">
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date()); ?>
                            </time>
                            &middot;
                            <?php the_author(); ?>
                        </p>
                    </header>
                    <div class="post-card__excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                    <p class="post-card__more">
                        <a href="<?php the_permalink(); ?>">
                            <?php esc_html_e('Read more', 'starter-theme'); ?> &rarr;
                        </a>
                    </p>
                </article>
            <?php endwhile; ?>
        </div>

        <?php
        the_posts_pagination([
            'prev_text' => __('&larr; Previous', 'starter-theme'),
            'next_text' => __('Next &rarr;', 'starter-theme'),
        ]);
        ?>
    <?php else : ?>
        <article class="post-empty">
            <h2><?php esc_html_e('Nothing here yet', 'starter-theme'); ?></h2>
            <p><?php esc_html_e('Once you publish a post it will show up here.', 'starter-theme'); ?></p>
            <?php get_search_form(); ?>
        </article>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
