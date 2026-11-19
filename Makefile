.PHONY: help up down build restart logs ps shell-php shell-nginx clean

help:
	@echo "Доступные команды:"
	@echo "  make up          - запустить контейнеры (без пересборки)"
	@echo "  make down        - остановить и удалить контейнеры"
	@echo "  make build       - пересобрать образы и запустить (после правок файлов!)"
	@echo "  make restart     - перезапустить контейнеры"
	@echo "  make logs        - показать логи в реальном времени"
	@echo "  make ps          - список запущенных контейнеров"
	@echo "  make shell-php   - войти в контейнер PHP"
	@echo "  make shell-nginx - войти в контейнер Nginx"
	@echo "  make clean       - остановить всё и удалить volume"

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose up -d --build

restart:
	docker compose restart

logs:
	docker compose logs -f

ps:
	docker compose ps

shell-php:
	docker compose exec php sh

shell-nginx:
	docker compose exec nginx sh

clean:
	docker compose down -v