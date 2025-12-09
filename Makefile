down:
	docker compose down

up:
	docker compose up

build:
	make down
	docker compose up --build -d

migrate:
	docker compose exec laravel-app php artisan migrate:fresh --seed

test:
	docker compose exec laravel-app vendor/bin/phpunit

