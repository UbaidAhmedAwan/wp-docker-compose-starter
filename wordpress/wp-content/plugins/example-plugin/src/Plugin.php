<?php
/**
 * Main plugin bootstrap class.
 *
 * @package ExamplePlugin
 */

declare(strict_types=1);

namespace ExamplePlugin;

use ExamplePlugin\Admin\SettingsPage;
use ExamplePlugin\Frontend\Shortcode;
use ExamplePlugin\CLI\GreetCommand;

final class Plugin
{
    public const OPTION_KEY = 'example_plugin_settings';

    private static ?self $instance = null;

    private bool $booted = false;

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    private function __construct()
    {
    }

    /**
     * Wire up everything. Idempotent.
     */
    public function boot(): void
    {
        if ($this->booted) {
            return;
        }
        $this->booted = true;

        // Translations.
        add_action('init', [$this, 'loadTextdomain']);

        // Frontend.
        (new Shortcode())->register();

        // Admin settings page (only loaded in wp-admin to keep the frontend cheap).
        if (is_admin()) {
            (new SettingsPage())->register();
        }

        // WP-CLI command.
        if (defined('WP_CLI') && \WP_CLI) {
            \WP_CLI::add_command('example', GreetCommand::class);
        }
    }

    public function loadTextdomain(): void
    {
        load_plugin_textdomain(
            'example-plugin',
            false,
            dirname(plugin_basename(EXAMPLE_PLUGIN_FILE)) . '/languages'
        );
    }

    /**
     * Activation hook — seed defaults so the settings page never shows empty fields.
     */
    public static function activate(): void
    {
        $existing = get_option(self::OPTION_KEY, []);
        if (!is_array($existing) || empty($existing)) {
            add_option(self::OPTION_KEY, [
                'greeting' => __('Hello from Example Plugin', 'example-plugin'),
                'enabled'  => 1,
            ]);
        }

        // Force a permalink flush so any future custom post types register cleanly.
        flush_rewrite_rules();
    }

    /**
     * Deactivation hook — keep settings, just clean caches.
     */
    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }

    /**
     * Typed settings accessor used by the rest of the plugin.
     *
     * @return array{greeting:string, enabled:int}
     */
    public static function settings(): array
    {
        $defaults = ['greeting' => 'Hello', 'enabled' => 1];
        $stored   = get_option(self::OPTION_KEY, []);
        return array_merge($defaults, is_array($stored) ? $stored : []);
    }
}
