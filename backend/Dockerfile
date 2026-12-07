# Image de développement : PHP CLI + extensions Symfony/PostgreSQL + Composer.
FROM php:8.3-cli-alpine

RUN apk add --no-cache icu-dev libzip-dev postgresql-dev git unzip \
    && docker-php-ext-install intl opcache pdo_pgsql zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

EXPOSE 8000
