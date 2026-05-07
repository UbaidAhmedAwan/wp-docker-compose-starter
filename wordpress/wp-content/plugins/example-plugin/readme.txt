=== Example Plugin ===
Contributors: ubaidahmedawan
Tags: scaffold, starter, psr-4, wp-cli, oop
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A reference plugin demonstrating PSR-4 autoloading, OOP structure, an admin settings page, a shortcode, and a WP-CLI command.

== Description ==

This plugin is a starting point for real client work. It is intentionally small but follows modern PHP and WordPress patterns:

* PSR-4 autoloading via Composer (with a runtime fallback for zero-config installs)
* Strict-typed PHP 8.1+ classes under the `ExamplePlugin\` namespace
* Settings API integration with proper sanitization
* `[example_greeting]` shortcode that reads from those settings
* `wp example greet` WP-CLI command with documented options
* Activation / deactivation hooks that flush rewrite rules

== Installation ==

1. Drop the `example-plugin` directory into `wp-content/plugins/`.
2. Run `composer install` inside the plugin directory (optional — autoloader fallback works without it).
3. Activate the plugin through the Plugins screen in WordPress.
4. Configure under **Settings -> Example Plugin**.

== Usage ==

Shortcode:

    [example_greeting name="World"]

WP-CLI:

    wp example greet --name=World
    wp example greet --name=World --shout

== Frequently Asked Questions ==

= Why no service container? =

For a scaffold this small, hand-wired construction in `Plugin::boot()` is clearer than a DI container. Swap in PHP-DI or league/container the moment you have more than five collaborating classes.

= How do I add a custom post type? =

Create `src/PostTypes/MyType.php`, register it from `Plugin::boot()`, and call `flush_rewrite_rules()` in your activation hook.

== Changelog ==

= 1.0.0 =
* Initial release.
