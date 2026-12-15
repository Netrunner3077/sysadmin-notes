FROM composer:2 AS vendor

WORKDIR /app

COPY project-root/composer.json project-root/composer.lock ./

RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

FROM php:8.3-fpm-alpine

RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html

COPY project-root/ /var/www/html/
COPY --from=vendor /app/vendor /var/www/html/vendor

RUN mkdir -p /var/www/html/storage/cache /var/www/html/storage/uploads/avatars \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R 775 /var/www/html/storage

RUN printf 'upload_max_filesize = 2M\npost_max_size = 8M\nmemory_limit = 256M\n' \
    > /usr/local/etc/php/conf.d/uploads.ini

EXPOSE 9000
