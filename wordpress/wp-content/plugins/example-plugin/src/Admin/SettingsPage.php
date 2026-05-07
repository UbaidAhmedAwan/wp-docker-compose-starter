<?php
/**
 * Admin settings page using the WP Settings API.
 *
 * @package ExamplePlugin
 */

declare(strict_types=1);

namespace ExamplePlugin\Admin;

use ExamplePlugin\Plugin;

final class SettingsPage
{
    private const MENU_SLUG  = 'example-plugin';
    private const GROUP      = 'example_plugin_group';
    private const SECTION    = 'example_plugin_main';

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenu']);
        add_action('admin_init', [$this, 'registerSettings']);
    }

    public function addMenu(): void
    {
        add_options_page(
            __('Example Plugin', 'example-plugin'),
            __('Example Plugin', 'example-plugin'),
            'manage_options',
            self::MENU_SLUG,
            [$this, 'render']
        );
    }

    public function registerSettings(): void
    {
        register_setting(
            self::GROUP,
            Plugin::OPTION_KEY,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
                'default'           => ['greeting' => 'Hello', 'enabled' => 1],
            ]
        );

        add_settings_section(
            self::SECTION,
            __('Greeting Settings', 'example-plugin'),
            static function (): void {
                echo '<p>' . esc_html__('These values control the [example_greeting] shortcode.', 'example-plugin') . '</p>';
            },
            self::MENU_SLUG
        );

        add_settings_field(
            'greeting',
            __('Greeting message', 'example-plugin'),
            [$this, 'renderGreetingField'],
            self::MENU_SLUG,
            self::SECTION
        );

        add_settings_field(
            'enabled',
            __('Enable shortcode', 'example-plugin'),
            [$this, 'renderEnabledField'],
            self::MENU_SLUG,
            self::SECTION
        );
    }

    /**
     * @param array<string,mixed> $input
     * @return array{greeting:string, enabled:int}
     */
    public function sanitize(array $input): array
    {
        return [
            'greeting' => isset($input['greeting']) ? sanitize_text_field((string) $input['greeting']) : '',
            'enabled'  => !empty($input['enabled']) ? 1 : 0,
        ];
    }

    public function renderGreetingField(): void
    {
        $settings = Plugin::settings();
        printf(
            '<input type="text" name="%1$s[greeting]" value="%2$s" class="regular-text" />',
            esc_attr(Plugin::OPTION_KEY),
            esc_attr($settings['greeting'])
        );
    }

    public function renderEnabledField(): void
    {
        $settings = Plugin::settings();
        printf(
            '<label><input type="checkbox" name="%1$s[enabled]" value="1" %2$s /> %3$s</label>',
            esc_attr(Plugin::OPTION_KEY),
            checked(1, (int) $settings['enabled'], false),
            esc_html__('Enable the [example_greeting] shortcode', 'example-plugin')
        );
    }

    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Example Plugin', 'example-plugin'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields(self::GROUP);
                do_settings_sections(self::MENU_SLUG);
                submit_button();
                ?>
            </form>
            <hr>
            <h2><?php esc_html_e('Usage', 'example-plugin'); ?></h2>
            <p><code>[example_greeting name="World"]</code></p>
            <p><code>wp example greet --name=World</code></p>
        </div>
        <?php
    }
}
