# Stage 1: Install dependensi PHP produksi (diperlukan juga oleh Tailwind/Filament saat build CSS)
FROM php:8.4-cli AS php_deps

COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN install-php-extensions intl pdo_pgsql pdo_sqlite gd zip bcmath

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .
RUN composer dump-autoload --no-dev --optimize --no-scripts

# Stage 2: Build aset Vite (app.css + tema Filament admin)
FROM node:22-alpine AS frontend_build

WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
RUN npm ci

COPY resources ./resources
COPY app/Filament ./app/Filament
COPY --from=php_deps /app/vendor ./vendor

RUN mkdir -p storage/framework/views public && npm run build

# Stage 3: Runtime Apache + PHP 8.4 untuk Render
FROM php:8.4-apache

COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions intl pdo_pgsql pdo_sqlite gd zip bcmath opcache \
    && a2enmod rewrite headers

WORKDIR /var/www/html

COPY --from=php_deps /app /var/www/html
COPY --from=frontend_build /app/public/build /var/www/html/public/build
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/start.sh /usr/local/bin/start.sh

RUN sed -i 's/\r$//' /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= php artisan package:discover --ansi \
    && APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= php artisan filament:assets \
    && chown -R www-data:www-data storage bootstrap/cache public

EXPOSE 10000

CMD ["/usr/local/bin/start.sh"]
