# Production image for SIAKAD (Yii2 advanced template: frontend + backend in one container).
#
# Build : docker build -t rpl-siakad .
# Run   : docker run --rm -p 8080:80 \
#           -e DB_DSN="mysql:host=HOST;port=3306;dbname=DBNAME" \
#           -e DB_USER=USER -e DB_PASSWORD=PASS \
#           rpl-siakad
#
# The container serves the student/lecturer portal at / and the admin panel at /backend.

FROM php:8.3-apache

# PHP extensions required by Yii2 (pdo_mysql, intl, gd, zip) + tools for Composer.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql intl zip gd opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install dependencies in a separate layer so rebuilds are fast.
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress \
        --optimize-autoloader \
    && composer clear-cache

COPY . .
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-siakad.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p runtime frontend/runtime backend/runtime \
        frontend/web/assets backend/web/assets \
    && chown -R www-data:www-data runtime frontend/runtime backend/runtime \
        frontend/web/assets backend/web/assets

ENV YII_ENV=prod \
    YII_DEBUG=0 \
    PORT=80

EXPOSE 80

# The php:apache entrypoint forwards to this script, which applies DB migrations
# (on first boot) and then starts Apache on $PORT.
CMD ["bash", "/usr/local/bin/entrypoint.sh"]
