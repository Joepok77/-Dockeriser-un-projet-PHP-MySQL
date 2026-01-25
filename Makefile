.PHONY: up down logs reset

up:
	docker-compose up -d

down:
	docker-compose down

logs:
	docker-compose logs -f

reset:
	@chmod +x reset.sh
	@./reset.sh
