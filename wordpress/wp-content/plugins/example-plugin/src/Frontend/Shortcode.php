<?php
/**
 * Frontend shortcode: [example_greeting name="World"]
 *
 * @package ExamplePlugin
 */

declare(strict_types=1);

namespace ExamplePlugin\Frontend;

use ExamplePlugin\Plugin;

final class Shortcode
{
    public const TAG = 'example_greeting';

    public function register(): void
    {
        add_shortcode(self::TAG, [$this, 'render']);
    }

    /**
     * @param array<string,mixed>|string $atts
     */
    public function render(array|string $atts = [], ?string $content = null): string
    {
        $settings = Plugin::settings();

        if (empty($settings['enabled'])) {
            return '';
        }

        $atts = shortcode_atts(
            ['name' => 'friend'],
            is_array($atts) ? $atts : [],
            self::TAG
        );

        $name = sanitize_text_field((string) $atts['name']);

        return sprintf(
            '<p class="example-greeting">%s, %s!</p>',
            esc_html($settings['greeting']),
            esc_html($name)
        );
    }
}
