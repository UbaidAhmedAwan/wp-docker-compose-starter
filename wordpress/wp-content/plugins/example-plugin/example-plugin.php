<?php
/**
 * Plugin Name:       Example Plugin
 * Plugin URI:        https://github.com/UbaidAhmedAwan/wp-docker-compose-starter
 * Description:       Reference plugin demonstrating PSR-4 autoloading, OOP structure, an admin settings page, a [example_greeting] shortcode, and a WP-CLI command. A solid starting point for real client work.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.1
 * Author:            Ubaid Ahmed Awan
 * Author URI:        https://github.com/UbaidAhmedAwan
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       example-plugin
 * Domain Path:       /languages
 *
 * @package ExamplePlugin
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('EXAMPLE_PLUGIN_VERSION', '1.0.0');
define('EXAMPLE_PLUGIN_FILE', __FILE__);
define('EXAMPLE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('EXAMPLE_PLUGIN_URL', plugin_dir_url(__FILE__));

// Composer autoload (preferred) with a tiny PSR-4 fallback so the plugin
// works out-of-the-box even before `composer install` is run.
$autoload = EXAMPLE_PLUGIN_DIR . 'vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'ExamplePlugin\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $relative = substr($class, strlen($prefix));
        $path     = EXAMPLE_PLUGIN_DIR . 'src/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($path)) {
            require_once $path;
        }
    });
}

register_activation_hook(__FILE__, [\ExamplePlugin\Plugin::class, 'activate']);
register_deactivation_hook(__FILE__, [\ExamplePlugin\Plugin::class, 'deactivate']);

add_action('plugins_loaded', static function (): void {
    \ExamplePlugin\Plugin::instance()->boot();
});
