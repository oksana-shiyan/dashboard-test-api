FROM itdevgroup/php-fpm8.2

RUN apt-get update
RUN apt-get install php8.2-xdebug
COPY xdebug.ini /etc/php/8.2/mods-available/xdebug.ini

EXPOSE 9000

