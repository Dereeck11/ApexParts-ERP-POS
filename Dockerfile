FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite headers \
    && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY . /var/www/html/

RUN rm -rf /var/www/html/.git /var/www/html/.github /var/www/html/docs \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80
