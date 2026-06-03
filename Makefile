COMPOSE ?= docker compose

.PHONY: up down reset canary-log

up:
	$(COMPOSE) up -d --build

down:
	$(COMPOSE) down

reset:
	$(COMPOSE) down -v --remove-orphans
	$(COMPOSE) --profile tools run --rm flagger
	$(COMPOSE) up -d --build

canary-log:
	$(COMPOSE) exec canary sh -lc 'test -f /logs/access.log && cat /logs/access.log || true'
