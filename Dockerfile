# syntax=docker/dockerfile:1

FROM composer:2.8 AS vendor
WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

FROM node:20-alpine AS node_builder
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install
COPY . .
RUN npm run build

FROM php:8.2-fpm-alpine
WORKDIR /var/www/html

RUN apk add --no-cache \
    bash \
    curl \
    git \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    openssl \
    postgresql-dev \
    zip \
    unzip \
  && docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pcntl \
    bcmath \
    intl \
    zip \
  && pecl install redis \
  && docker-php-ext-enable redis \
  && rm -rf /var/cache/apk/*

COPY --from=vendor /app/vendor ./vendor
COPY --from=vendor /app/composer.lock ./composer.lock
COPY --from=node_builder /app/public ./public
COPY --from=node_builder /app/resources ./resources
COPY --from=node_builder /app/vite.config.js ./vite.config.js
COPY --from=node_builder /app/package.json ./package.json
COPY --from=node_builder /app/package-lock.json ./package-lock.json

COPY . .

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
