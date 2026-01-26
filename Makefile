.PHONY: up down logs reset prod-up prod-down prod-logs prod-reset

up:
	docker compose -f docker-compose.dev.yml up -d

down:
	docker compose -f docker-compose.dev.yml down

logs:
	docker compose -f docker-compose.dev.yml logs -f

reset:
	@chmod +x reset.sh
	@./reset.sh

prod-up:
	docker compose -f docker-compose.prod.yml up -d --build

prod-down:
	docker compose -f docker-compose.prod.yml down

prod-logs:
	docker compose -f docker-compose.prod.yml logs -f

prod-reset:
	docker compose -f docker-compose.prod.yml down -v
	docker compose -f docker-compose.prod.yml up -d --build
