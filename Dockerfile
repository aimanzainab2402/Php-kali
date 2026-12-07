# PHP + Apache image for the Student Information System
FROM php:8.2-apache

# Install the PHP extension required to connect to MySQL.
RUN docker-php-ext-install pdo_mysql

# Serve the application from its public/ directory.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
