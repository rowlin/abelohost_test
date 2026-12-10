up :
	docker compose up -d

down :
	docker compose down

sh :
	docker compose exec php-fpm sh

seed :
	docker compose exec -T -w /var/www/html php-fpm php bin/seed.php --categories=$(or $(CATEGORIES),3) --posts=$(or $(POSTS),15) --fresh

test :
	docker compose exec -T -w /var/www/html php-fpm php vendor/bin/phpunit

init :
	docker compose up -d --build
	docker compose exec -T -w /var/www/html php-fpm php bin/seed.php --categories=$(or $(CATEGORIES),3) --posts=$(or $(POSTS),15) --fresh --wait=30
