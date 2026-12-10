FROM php:8.3-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libsqlite3-dev \
    && docker-php-ext-install zip pdo pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN cp .env.example .env \
    && sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && php artisan key:generate \
    && mkdir -p database \
    && touch database/database.sqlite \
    && php artisan migrate --force \
    && php artisan storage:link

EXPOSE 8000
CMD php artisan serve --host=0.0.0.0 --port=8000
