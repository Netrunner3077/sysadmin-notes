FROM php:8.3-fpm-alpine

# Расширения для работы с БД (понадобятся на этапе PHP)
RUN docker-php-ext-install pdo pdo_mysql

# Рабочая директория
WORKDIR /var/www/html

# Порт php-fpm (по умолчанию 9000, указываем явно)
EXPOSE 9000