FROM php:8.2-apache

# Install mysqli and pdo_mysql extentions to connect to a database
RUN docker-php-ext-install mysqli pdo pdo_mysql

COPY . /var/www/html/
EXPOSE 80