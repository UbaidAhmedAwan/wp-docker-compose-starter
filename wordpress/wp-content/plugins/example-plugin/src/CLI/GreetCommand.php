<?php
/**
 * WP-CLI command: `wp example greet --name=World`
 *
 * @package ExamplePlugin
 */

declare(strict_types=1);

namespace ExamplePlugin\CLI;

use ExamplePlugin\Plugin;
use WP_CLI;
use WP_CLI_Command;

final class GreetCommand extends WP_CLI_Command
{
    /**
     * Print a configurable greeting.
     *
     * ## OPTIONS
     *
     * [--name=<name>]
     * : Who to greet.
     * ---
     * default: World
     * ---
     *
     * [--shout]
     * : Render in upper-case.
     *
     * ## EXAMPLES
     *
     *     wp example greet
     *     wp example greet --name=Ubaid
     *     wp example greet --name=Ubaid --shout
     *
     * @when after_wp_load
     *
     * @param array<int,string>    $args
     * @param array<string,string> $assoc_args
     */
    public function greet(array $args, array $assoc_args): void
    {
        $settings = Plugin::settings();
        $name     = (string) ($assoc_args['name'] ?? 'World');
        $message  = sprintf('%s, %s!', $settings['greeting'], $name);

        if (isset($assoc_args['shout'])) {
            $message = strtoupper($message);
        }

        WP_CLI::success($message);
    }
}
