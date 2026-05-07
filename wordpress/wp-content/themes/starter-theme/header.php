<?php
/**
 * The header for the theme.
 *
 * @package StarterTheme
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content', 'starter-theme'); ?></a>

<header class="site-header" role="banner">
    <div class="site-header__inner">
        <div class="site-branding">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <p class="site-title">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <?php bloginfo('name'); ?>
                    </a>
                </p>
                <?php if ($desc = get_bloginfo('description', 'display')) : ?>
                    <p class="site-description"><?php echo esc_html($desc); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <nav class="site-nav" role="navigation" aria-label="<?php esc_attr_e('Primary', 'starter-theme'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'site-nav__list',
                'fallback_cb'    => false,
                'depth'          => 2,
            ]);
            ?>
        </nav>
    </div>
</header>

<main id="main" class="site-main" role="main">
