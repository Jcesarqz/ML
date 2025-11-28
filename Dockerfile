# Multi-stage build for Laravel app

FROM composer:2.8 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress --no-scripts

FROM node:18 AS frontend
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install --silent || npm install
COPY resources ./resources
COPY vite.config.js ./
RUN npm run build || true

FROM php:8.2-fpm-alpine AS app
WORKDIR /var/www/html

# Sistema y extensiones PHP necesarios para Laravel
RUN apk add --no-cache bash git zip unzip icu-dev libzip-dev libpng-dev oniguruma-dev \
    && docker-php-ext-install pdo pdo_mysql intl zip gd \
    && rm -rf /var/cache/apk/*

# Copiar código y dependencias
COPY . .
COPY --from=vendor /app/vendor ./vendor
# Copiar assets construidos si existen (ignora errores si no hubo build)
COPY --from=frontend /app/public ./public

# Opcional: genera key y optimiza en runtime (puedes mover a entrypoint)
RUN php artisan key:generate --force || true

CMD ["php-fpm"]
