<?php
/**
 * Starter Theme — bootstrap.
 *
 * @package StarterTheme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('STARTER_THEME_VERSION', '1.0.0');

/**
 * Theme supports & nav menus.
 */
add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('starter-theme', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    add_theme_support('align-wide');

    register_nav_menus([
        'primary' => __('Primary Menu', 'starter-theme'),
        'footer'  => __('Footer Menu', 'starter-theme'),
    ]);
});

/**
 * Enqueue versioned, cache-busted assets.
 */
add_action('wp_enqueue_scripts', static function (): void {
    $css = '/assets/css/app.css';
    $js  = '/assets/js/app.js';

    wp_enqueue_style(
        'starter-theme',
        get_template_directory_uri() . $css,
        [],
        (string) @filemtime(get_template_directory() . $css) ?: STARTER_THEME_VERSION
    );

    wp_enqueue_script(
        'starter-theme',
        get_template_directory_uri() . $js,
        [],
        (string) @filemtime(get_template_directory() . $js) ?: STARTER_THEME_VERSION,
        true
    );
});

/**
 * A tiny excerpt-length tweak so blog index cards aren't a wall of text.
 */
add_filter('excerpt_length', static fn (int $length): int => 30);
add_filter('excerpt_more', static fn (string $more): string => '&hellip;');

/**
 * Register a sidebar so widgets work out of the box.
 */
add_action('widgets_init', static function (): void {
    register_sidebar([
        'name'          => __('Primary Sidebar', 'starter-theme'),
        'id'            => 'sidebar-primary',
        'description'   => __('Appears on posts and pages.', 'starter-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ]);
});
