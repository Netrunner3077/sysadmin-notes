FROM nginx:alpine

# Удаляем дефолтный конфиг nginx
RUN rm /etc/nginx/conf.d/default.conf

# Копируем свой конфиг
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

COPY project-root/public/ /var/www/html/public/

EXPOSE 80
