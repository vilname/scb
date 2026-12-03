FROM php:8.4-fpm-alpine

# Установка системных зависимостей и инструментов сборки (для компиляции расширений)
RUN apk add --no-cache \
    git \
    unzip \
    libzip-dev \
    icu-dev \
    linux-headers \
    librdkafka-dev \
    $PHPIZE_DEPS

# Установка расширений PHP
RUN docker-php-ext-install pdo_mysql zip intl bcmath

RUN pecl install rdkafka \
    && docker-php-ext-enable rdkafka

# Установка Xdebug (рекомендуется официальный установщик или pecl)
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Копирование пользовательской конфигурации Xdebug
COPY docker/php/xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Установка Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

# Очистка инструментов сборки (уменьшение размера образа, но в dev это не критично, можно сохранить для удобства отладки)
RUN apk del $PHPIZE_DEPS

EXPOSE 9000

CMD ["php-fpm"]
