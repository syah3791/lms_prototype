.PHONY: build up down logs fresh migrate seed restart

build:
	docker-compose build --no-cache

up:
	docker-compose up -d

down:
	docker-compose down

logs:
	docker-compose logs -f

restart:
	docker-compose restart

fresh: down build up
	docker-compose exec app php artisan migrate:fresh --seed

migrate:
	docker-compose exec app php artisan migrate

seed:
	docker-compose exec app php artisan db:seed

key:
	docker-compose exec app php artisan key:generate

install:
	docker-compose run --rm app composer install
	docker-compose run --rm app npm ci
	docker-compose run --rm app npm run build
	docker-compose exec app php artisan migrate
	docker-compose exec app php artisan db:seed
