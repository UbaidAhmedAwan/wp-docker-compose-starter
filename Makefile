.PHONY: help up down restart logs shell wp setup install backup restore clean nuke ps

PROJECT ?= wpdev
COMPOSE := docker compose
WP      := $(COMPOSE) run --rm wpcli wp --allow-root

help:
	@echo "WP Docker Starter — available targets:"
	@echo "  make setup      — first-time bootstrap (env + up + WP install)"
	@echo "  make up         — start all containers"
	@echo "  make down       — stop all containers"
	@echo "  make restart    — restart all containers"
	@echo "  make ps         — list running containers"
	@echo "  make logs       — tail logs (Ctrl+C to exit)"
	@echo "  make shell      — bash shell inside the wordpress container"
	@echo "  make wp CMD='…' — run a WP-CLI command, e.g. make wp CMD='plugin list'"
	@echo "  make backup     — dump the database to scripts/db-backups/"
	@echo "  make restore F=file.sql — restore a DB dump"
	@echo "  make clean      — stop + remove containers (keeps volumes)"
	@echo "  make nuke       — clean + delete volumes (DESTROYS DATA)"

setup:
	@./scripts/setup.sh

up:
	$(COMPOSE) up -d
	@echo "WP:        http://localhost:$${WP_PORT:-8080}"
	@echo "phpMyAdmin: http://localhost:$${PMA_PORT:-8081}"
	@echo "Mailpit:    http://localhost:$${MAILPIT_HTTP_PORT:-8025}"

down:
	$(COMPOSE) down

restart:
	$(COMPOSE) restart

ps:
	$(COMPOSE) ps

logs:
	$(COMPOSE) logs -f --tail=100

shell:
	$(COMPOSE) exec wordpress bash

wp:
	@if [ -z "$(CMD)" ]; then echo "Usage: make wp CMD='plugin list'"; exit 1; fi
	$(WP) $(CMD)

backup:
	@./scripts/backup-db.sh

restore:
	@if [ -z "$(F)" ]; then echo "Usage: make restore F=path/to/dump.sql"; exit 1; fi
	@./scripts/backup-db.sh restore "$(F)"

clean:
	$(COMPOSE) down --remove-orphans

nuke:
	$(COMPOSE) down -v --remove-orphans
	@echo "All containers and volumes destroyed."
