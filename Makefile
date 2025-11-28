init: build up composer-install

up:
	docker compose up -d --remove-orphans

down:
	docker compose down -v --remove-orphans

build:
	docker compose build

composer-install:
	docker-compose exec php composer install

run-tests:
	docker-compose exec php bin/phpunit

code-quality-checks: cs-check phpstan

cs-fix:
	docker-compose exec php composer cs:fix

cs-check:
	docker-compose exec php composer cs:check

phpstan:
	docker-compose exec php composer phpstan
