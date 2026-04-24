FROM php:8.4-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli     && a2enmod rewrite

COPY ./app/ /var/www/html/

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html
