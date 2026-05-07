<?php
/**
 * The footer for the theme.
 *
 * @package StarterTheme
 */
?>
</main><!-- #main -->

<footer class="site-footer" role="contentinfo">
    <div class="site-footer__inner">
        <nav class="site-footer__nav" aria-label="<?php esc_attr_e('Footer', 'starter-theme'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'site-footer__list',
                'fallback_cb'    => false,
                'depth'          => 1,
            ]);
            ?>
        </nav>

        <p class="site-footer__credit">
            &copy; <?php echo esc_html((string) date('Y')); ?>
            <?php bloginfo('name'); ?>.
            <?php esc_html_e('Built with the WP Docker Starter.', 'starter-theme'); ?>
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
