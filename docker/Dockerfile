FROM composer:2 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction

FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY --from=vendor /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/blog
COPY --from=vendor /app/vendor ./vendor
COPY . .

RUN composer dump-autoload --optimize --no-dev \
    && php bin/scss.php \
    && mkdir -p var/templates_c public/uploads \
    && chown -R www-data:www-data var public/uploads
