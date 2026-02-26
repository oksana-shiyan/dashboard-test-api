## Set up
1. Make .env `cp .env.example .env`
2. Run docker `docker-compose up -d`
3. Install vendors `docker-compose exec php-fpm composer install`
4. Generate app key `docker-compose exec php-fpm php artisan key:generate`
5. Run migration `docker-compose exec php-fpm php artisan migrate --seed`
6. Run setting seeder `docker-compose exec php-fpm php artisan setting:sync`
