#!/usr/bin/env bash
#
# scripts/setup.sh — One-shot bootstrap for the WP Docker dev env.
# Brings up the stack, waits for MySQL, then installs WordPress via WP-CLI
# so you never see the 5-minute install wizard again.
#
set -euo pipefail

cd "$(dirname "$0")/.."

CYAN='\033[0;36m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; RED='\033[0;31m'; NC='\033[0m'
log()  { echo -e "${CYAN}[setup]${NC} $*"; }
ok()   { echo -e "${GREEN}[ ok  ]${NC} $*"; }
warn() { echo -e "${YELLOW}[warn]${NC} $*"; }
die()  { echo -e "${RED}[fail]${NC} $*" >&2; exit 1; }

# --- 1. .env ---------------------------------------------------------------
if [[ ! -f .env ]]; then
  log "No .env found — copying from .env.example"
  cp .env.example .env
  ok ".env created. Edit it now if you want non-default credentials."
fi

# shellcheck disable=SC1091
set -a; source .env; set +a

: "${SITE_URL:?SITE_URL is required in .env}"
: "${SITE_TITLE:?SITE_TITLE is required in .env}"
: "${ADMIN_USER:?ADMIN_USER is required in .env}"
: "${ADMIN_PASSWORD:?ADMIN_PASSWORD is required in .env}"
: "${ADMIN_EMAIL:?ADMIN_EMAIL is required in .env}"

# --- 2. Required dirs ------------------------------------------------------
mkdir -p scripts/db-backups
mkdir -p wordpress/wp-content/themes
mkdir -p wordpress/wp-content/plugins
touch    scripts/db-backups/.gitkeep

# --- 3. Bring up the stack -------------------------------------------------
log "Starting Docker services…"
docker compose up -d

# --- 4. Wait for MySQL -----------------------------------------------------
log "Waiting for MySQL to accept connections…"
for i in {1..60}; do
  if docker compose exec -T mysql mysqladmin ping -h localhost \
        -u root -p"${MYSQL_ROOT_PASSWORD}" --silent >/dev/null 2>&1; then
    ok "MySQL is up."
    break
  fi
  sleep 2
  [[ $i -eq 60 ]] && die "MySQL never became ready."
done

# --- 5. Wait for WordPress files to land in the volume --------------------
log "Waiting for WordPress core files…"
for i in {1..30}; do
  if docker compose exec -T wordpress test -f /var/www/html/wp-settings.php; then
    ok "WordPress core present."
    break
  fi
  sleep 2
  [[ $i -eq 30 ]] && die "WP core files never appeared."
done

WP() { docker compose run --rm -T wpcli wp --allow-root "$@"; }

# --- 6. Install WP if not already installed -------------------------------
if WP core is-installed >/dev/null 2>&1; then
  ok "WordPress already installed — skipping installer."
else
  log "Installing WordPress…"
  WP core install \
    --url="${SITE_URL}" \
    --title="${SITE_TITLE}" \
    --admin_user="${ADMIN_USER}" \
    --admin_password="${ADMIN_PASSWORD}" \
    --admin_email="${ADMIN_EMAIL}" \
    --skip-email
  ok "WordPress installed."
fi

# --- 7. Sane defaults ------------------------------------------------------
log "Applying sensible defaults…"
WP rewrite structure '/%postname%/' --hard >/dev/null
WP option update blogdescription "Built with the WP Docker Starter" >/dev/null
WP option update timezone_string "UTC" >/dev/null

# --- 8. Activate bundled theme + plugin -----------------------------------
if WP theme is-installed starter-theme >/dev/null 2>&1; then
  WP theme activate starter-theme >/dev/null
  ok "Theme 'starter-theme' activated."
else
  warn "starter-theme not detected — skipping activation."
fi

if WP plugin is-installed example-plugin >/dev/null 2>&1; then
  WP plugin activate example-plugin >/dev/null
  ok "Plugin 'example-plugin' activated."
else
  warn "example-plugin not detected — skipping activation."
fi

# --- 9. Summary ------------------------------------------------------------
echo
ok "Done. Your stack is live:"
echo "    Site:        ${SITE_URL}"
echo "    Admin:       ${SITE_URL}/wp-admin  (${ADMIN_USER} / ${ADMIN_PASSWORD})"
echo "    phpMyAdmin:  http://localhost:${PMA_PORT:-8081}"
echo "    Mailpit:     http://localhost:${MAILPIT_HTTP_PORT:-8025}"
echo
echo "Next: 'make wp CMD=\"plugin list\"' or 'make logs'."
