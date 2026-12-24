FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    bash git unzip icu-dev libpq-dev oniguruma-dev libzip-dev linux-headers $PHPIZE_DEPS \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j$(nproc) pdo pdo_pgsql pgsql mbstring intl bcmath opcache pcntl zip \
    && apk del $PHPIZE_DEPS

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
