FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libsqlite3-dev \
    && docker-php-ext-install zip pdo pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN echo "APP_NAME=Laravel\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=true\nDB_CONNECTION=sqlite\nBCRYPT_ROUNDS=4\nSESSION_DRIVER=file" > .env
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN php artisan key:generate
RUN mkdir -p database && touch database/database.sqlite
RUN php artisan migrate --force
RUN php artisan storage:link

EXPOSE 8000
CMD php artisan serve --host=0.0.0.0 --port=8000
