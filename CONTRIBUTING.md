# Contributing

This is a personal opinionated WordPress local-dev starter. Feedback and corrections welcome via Issues; PRs are reviewed when I have time.

For larger changes, please open an Issue first to discuss the direction.

## Local development

See README.md for full setup. Run `make setup` for first-time bootstrap.

Quick checks before opening a PR:

- WordPress site loads at http://localhost:8080
- `make logs` shows no recurring errors
- `make wp CMD='cli version'` works
- `.env.example` documents any new variables you added
