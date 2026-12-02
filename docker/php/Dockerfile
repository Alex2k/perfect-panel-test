FROM php:8.5-fpm-alpine

# Ставим системные зависимости и собираем расширения
# (opcache в PHP 8.5 уже встроен в ядро, поэтому здесь его не указываем)
RUN apk add --no-cache \
        git \
        unzip \
        icu-dev \
        libzip-dev \
    && docker-php-ext-install -j$(nproc) \
        intl \
        pdo_mysql \
        zip

# Добавляем актуальный Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
