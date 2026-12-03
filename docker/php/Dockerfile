FROM php:8.5-fpm-alpine3.21

ARG UID=1000
ARG GID=1000

RUN apk add --no-cache \
        git \
        unzip \
        icu-dev \
        libzip-dev \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        intl \
        pdo_mysql \
        zip \
    && deluser www-data \
    && addgroup -g ${GID} www-data \
    && adduser -u ${UID} -G www-data -s /bin/sh -D www-data

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

RUN git config --global --add safe.directory /var/www/html
