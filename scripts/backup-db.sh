#!/usr/bin/env bash
#
# scripts/backup-db.sh — Dump or restore the WordPress database.
#
# Usage:
#   ./scripts/backup-db.sh                   # create timestamped dump
#   ./scripts/backup-db.sh restore <file>    # restore a dump
#
set -euo pipefail

cd "$(dirname "$0")/.."

[[ -f .env ]] || { echo "Missing .env — run 'make setup' first." >&2; exit 1; }
# shellcheck disable=SC1091
set -a; source .env; set +a

BACKUP_DIR="scripts/db-backups"
mkdir -p "$BACKUP_DIR"

cmd="${1:-dump}"

case "$cmd" in
  dump|"")
    TS="$(date +%Y%m%d-%H%M%S)"
    OUT="${BACKUP_DIR}/${MYSQL_DATABASE}-${TS}.sql.gz"
    echo "Dumping ${MYSQL_DATABASE} -> ${OUT}"
    docker compose exec -T mysql \
      mysqldump --single-transaction --quick --lock-tables=false \
                -u root -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}" \
      | gzip > "$OUT"
    SIZE="$(du -h "$OUT" | cut -f1)"
    echo "Done. ${OUT} (${SIZE})"
    ;;

  restore)
    FILE="${2:-}"
    [[ -z "$FILE" ]] && { echo "Usage: $0 restore <file.sql|.sql.gz>" >&2; exit 1; }
    [[ -f "$FILE" ]] || { echo "File not found: $FILE" >&2; exit 1; }

    echo "Restoring ${FILE} into ${MYSQL_DATABASE}…"
    if [[ "$FILE" == *.gz ]]; then
      gunzip -c "$FILE" | docker compose exec -T mysql \
        mysql -u root -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}"
    else
      docker compose exec -T mysql \
        mysql -u root -p"${MYSQL_ROOT_PASSWORD}" "${MYSQL_DATABASE}" < "$FILE"
    fi
    echo "Restore complete."
    ;;

  *)
    echo "Unknown command: $cmd" >&2
    echo "Usage: $0 [dump|restore <file>]" >&2
    exit 1
    ;;
esac
