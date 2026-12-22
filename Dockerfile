FROM php:8.4-cli
RUN apt-get update && apt-get install -y git unzip libsqlite3-dev libzip-dev libpng-dev libonig-dev libxml2-dev && docker-php-ext-install pdo_sqlite zip gd mbstring xml bcmath && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction || composer install --no-interaction
RUN mkdir -p database storage/framework/{cache,sessions,views} storage/logs bootstrap/cache && touch database/database.sqlite && chmod -R 777 storage bootstrap/cache database
ENV APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite DB_DATABASE=/app/database/database.sqlite
CMD sh -c "cp -n .env.example .env; php artisan key:generate --force; php artisan migrate --seed --force || php artisan migrate --force; php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"
