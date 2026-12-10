up :
	docker compose up -d

down :
	docker compose down

sh :
	docker compose exec php-fpm sh

install :
	docker compose exec -T -u $(shell id -u):$(shell id -g) -e COMPOSER_HOME=/tmp/composer -w /var/www/html php-fpm composer install --no-interaction

seed :
	docker compose exec -T -w /var/www/html php-fpm php bin/seed.php --categories=$(or $(CATEGORIES),3) --posts=$(or $(POSTS),15) --fresh

assets :
	docker compose exec -T -w /var/www/html php-fpm php bin/build-css.php

test :
	docker compose exec -T -w /var/www/html php-fpm php vendor/bin/phpunit

init :
	docker compose up -d --build
	docker compose exec -T -u $(shell id -u):$(shell id -g) -e COMPOSER_HOME=/tmp/composer -w /var/www/html php-fpm composer install --no-interaction
	docker compose exec -T -w /var/www/html php-fpm php bin/seed.php --categories=$(or $(CATEGORIES),3) --posts=$(or $(POSTS),15) --fresh --wait=30
