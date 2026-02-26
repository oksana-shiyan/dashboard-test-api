test-up:
	docker-compose -f docker-compose.test.yml up -d
test-down:
	docker-compose -f docker-compose.test.yml down
test-run:
	docker-compose -f docker-compose.test.yml exec php-fpm vendor/bin/phpunit
test-coverage:
	docker-compose -f docker-compose.test.yml exec php-fpm vendor/bin/phpunit -d memory_limit=-1 --coverage-html ./tests-coverage
