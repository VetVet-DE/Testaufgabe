FROM php:8.3-cli-alpine

WORKDIR /var/www/html

RUN docker-php-ext-install pdo pdo_mysql

COPY public ./public
COPY src ./src

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]


