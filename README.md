# WP Docker Compose Starter

[![License: GPL-2.0](https://img.shields.io/badge/license-GPL--2.0-blue.svg?style=flat-square)](LICENSE) [![WordPress](https://img.shields.io/badge/WordPress-latest-21759b.svg?style=flat-square)](https://wordpress.org) [![PHP](https://img.shields.io/badge/PHP-8-777bb4.svg?style=flat-square)](https://www.php.net) [![MySQL](https://img.shields.io/badge/MySQL-8-4479a1.svg?style=flat-square)](https://www.mysql.com) [![Docker](https://img.shields.io/badge/Docker-Compose-2496ed.svg?style=flat-square)](https://docs.docker.com/compose/) [![Make](https://img.shields.io/badge/Build-Make-427819.svg?style=flat-square)](https://www.gnu.org/software/make/)

A no-nonsense local development environment for WordPress. Spin up a fresh, fully installed WP site with one command, then start writing real code in real PHP files on your host machine.

After 30+ shipped WordPress sites I got tired of the same friction every time I started a new project: a different "local" app on every laptop, mystery PHP versions, mail going to the wrong inbox, and the 5-minute install wizard. So I built this.

## What you get

| Service     | Purpose                                 | Default URL                |
| ----------- | --------------------------------------- | -------------------------- |
| WordPress   | The site itself (latest WP, PHP 8)      | http://localhost:8080      |
| MySQL 8.0   | Database (also reachable on host:3306)  | mysql://localhost:3306     |
| phpMyAdmin  | DB inspection without leaving the browser | http://localhost:8081    |
| Mailpit     | Catches every outbound email; nothing leaves your machine | http://localhost:8025 |
| WP-CLI      | Sidecar container for scripted admin    | `make wp CMD='...'`        |

Plus a working starter theme, a working starter plugin, and shell scripts that don't surprise you.

## Quick start

```bash
git clone https://github.com/UbaidAhmedAwan/wp-docker-compose-starter.git mysite
cd mysite
make setup
```

That's it. `make setup` copies `.env.example` to `.env`, brings the stack up, waits for MySQL to be healthy, runs `wp core install`, sets pretty permalinks, and activates the bundled theme and plugin. Open http://localhost:8080 and you should see a real homepage.

If you want different credentials or ports, edit `.env` first, then run `make setup`.

## Daily commands

```bash
make up            # start everything
make down          # stop everything
make logs          # tail logs from all services
make shell         # bash into the WordPress container
make wp CMD='plugin list'           # any WP-CLI command
make wp CMD='user create alice alice@example.test --role=editor'
make backup        # gzip dump into scripts/db-backups/
make restore F=scripts/db-backups/wordpress-20260507-101500.sql.gz
make nuke          # destroy containers AND volumes (fresh start)
```

`make help` lists everything.

## Why this beats the usual local setup

Most "local WP" tools (you know the ones) are great on day one and a problem on day 90:

- **Hidden state.** They install MySQL globally, mutate your `/etc/hosts`, and put PHP somewhere you don't control. When something breaks, debugging is archaeology. This repo is just `docker compose down -v` away from a clean slate.
- **One PHP per laptop.** Need PHP 8.1 for one client and 8.3 for another? Bump `WP_VERSION` (or the image tag) in this repo and you're done. No version managers, no rebuilds.
- **Mail you can't see.** Real client work means contact forms, password resets, WooCommerce receipts. Mailpit catches every send so you can preview the actual HTML without spamming a Gmail inbox or paying for a transactional service in dev.
- **`wp-content/` is yours.** This repo deliberately bind-mounts `wp-content/themes` and `wp-content/plugins` from the host, while keeping core in a Docker volume. Your code is a normal directory in your editor; WordPress core stays untouched and uncommitted.
- **Scriptable.** Everything that matters is a shell script or a Make target. Onboarding a new dev is `make setup`, not a Notion page.

## Repository layout

```
.
├── docker-compose.yml          # Service definitions
├── .env.example                # Copy to .env, override anything
├── Makefile                    # All the verbs you'll actually type
├── scripts/
│   ├── setup.sh                # First-time bootstrap (idempotent)
│   ├── backup-db.sh            # Dump / restore the database
│   └── db-backups/             # Local-only dumps live here
└── wordpress/
    └── wp-content/
        ├── plugins/
        │   └── example-plugin/ # PSR-4, settings page, shortcode, WP-CLI cmd
        └── themes/
            └── starter-theme/  # Classic-PHP theme with sensible defaults
```

WordPress core, uploads, and `wp-admin/wp-includes` all live in named Docker volumes, so they aren't in git. Your custom code is the only thing under version control.

## The bundled plugin

`wp-content/plugins/example-plugin/` is a real plugin, not a stub. It demonstrates the patterns I reach for on every client project:

- PSR-4 autoloading via Composer, with a runtime fallback so it works before `composer install`
- Strict-typed PHP 8.1+ classes under the `ExamplePlugin\` namespace
- Settings API integration with proper sanitization callbacks
- A `[example_greeting]` shortcode that reads from those settings
- A `wp example greet` WP-CLI command with documented options
- Activation/deactivation hooks that flush rewrite rules

Try it after `make setup`:

```bash
make wp CMD='example greet --name=World'
```

Or drop `[example_greeting name="World"]` into a page.

## The bundled theme

`wp-content/themes/starter-theme/` is a small, opinionated classic-PHP theme. No block-theme experiments here; that's a different repo. What you get:

- Semantic HTML structure (`<header>`, `<main>`, `<footer>`, `<nav>`, `<article>`)
- A skip-link and proper screen-reader styles for a11y
- Filemtime-based cache busting on enqueued assets
- Light/dark mode via `prefers-color-scheme`
- Two registered nav menus and one sidebar
- Real templates: `index.php`, `single.php`, `page.php`, plus header/footer

It will render a homepage on a fresh install. Style it, fork it, tear it apart.

## What's next

Things this repo deliberately doesn't ship, but that you should add the moment you outgrow it:

- **Vite or esbuild** for theme assets. Drop a `package.json` next to `style.css` and point the enqueue at `dist/`.
- **Custom post types**. Add `src/PostTypes/` to the example plugin and register from `Plugin::boot()`.
- **PHPUnit + Brain Monkey** for unit tests, plus `wp-browser` for integration.
- **A CI pipeline**. PHPCS with WPCS, plus `wp db check` against a fresh container, runs cleanly in GitHub Actions.
- **Xdebug**. Uncomment a service override in a `docker-compose.override.yml` (gitignored) so you don't pay the perf cost when you don't need it.
- **HTTPS in dev**. Add a Caddy or Traefik service in front for `https://mysite.test`.

## Conventions I follow in this repo

- The `.env` file is local-only. Anything that should ship is in `.env.example`.
- Database dumps go to `scripts/db-backups/` and are gitignored except for a `.gitkeep`.
- Bash scripts use `set -euo pipefail` and exit non-zero on any failure. Every `setup.sh` step has a clear log line so failures point you at the cause.
- Composer is not required to use the plugin, but if you run `composer install`, the proper autoloader wins.

## License

GPL-2.0-or-later, matching WordPress itself.

## Author

Built by **Ubaid Ahmed Awan**, Senior Full-Stack Engineer.
30+ shipped WordPress sites in past roles. Currently solo engineer at [Signal](https://www.learnsignal.com), where I built and maintain Learnsignal: marketing site, custom Next.js LMS, Stripe billing, study planner, and course delivery.

- Portfolio: [ubaidahmedawan.github.io](https://ubaidahmedawan.github.io)
- LinkedIn: [linkedin.com/in/ubaidahmedawan](https://linkedin.com/in/ubaidahmedawan)
- GitHub: [@UbaidAhmedAwan](https://github.com/UbaidAhmedAwan)

