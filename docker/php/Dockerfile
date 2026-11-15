FROM php:8.3-fpm-alpine

# Расширения для работы с БД (пригодятся на этапе PHP)
RUN docker-php-ext-install pdo pdo_mysql

# Рабочая директория
WORKDIR /var/www/html

# Пока PHP-кода нет, копировать нечего.
# Когда появится public/index.php — добавить:
# COPY project-root/public /var/www/html/public

EXPOSE 9000