FROM php:8.3-fpm-alpine

# Расширения для работы с БД (пригодятся на этапе PHP)
RUN docker-php-ext-install pdo pdo_mysql

# Рабочая директория
WORKDIR /var/www/html

# PHP использует публичные файлы и закрытые исходники страниц.
COPY project-root/ /var/www/html/

EXPOSE 9000
