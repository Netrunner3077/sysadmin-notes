FROM nginx:alpine

# Удаляем дефолтный конфиг nginx
RUN rm /etc/nginx/conf.d/default.conf

# Копируем свой конфиг
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Копируем статические файлы
COPY project-root/html /var/www/html/html
COPY project-root/css /var/www/html/css
COPY project-root/img /var/www/html/img

EXPOSE 80