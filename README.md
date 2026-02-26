## Set up
1. Make .env `cp .env.example .env`
2. Create network `docker network create lb_processor_default`
3. Run docker `docker-compose up -d`
4. Install vendors `docker-compose exec php-fpm composer install`
5. Generate app key `docker-compose exec php-fpm php artisan key:generate`
6. Run migration `docker-compose exec php-fpm php artisan migrate --seed`
6. Run setting seeder `docker-compose exec php-fpm php artisan setting:sync`
