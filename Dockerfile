FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libsqlite3-dev \
    && docker-php-ext-install zip pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader \
    && mkdir -p storage/app/public storage/framework/{sessions,views,cache} storage/logs bootstrap/cache database \
    && touch storage/logs/laravel.log database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database public

CMD rm -rf public/storage && php artisan storage:link && php artisan config:clear && php artisan view:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}