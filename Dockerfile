FROM node:20-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build

FROM php:8.4-cli

# pdo_pgsql para o Postgres do Render; pdo_sqlite mantido para rodar a imagem localmente.
RUN apt-get update && apt-get install -y \
    git unzip libsqlite3-dev libpq-dev \
    && docker-php-ext-install pdo_sqlite pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .
COPY --from=frontend /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN mkdir -p database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

# O disco do container é efêmero: logs vão para stderr (aparecem no painel do Render)
# e sessão/cache ficam no banco, não em arquivos.
ENV LOG_CHANNEL=stderr \
    LOG_STACK=stderr \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=database

EXPOSE 10000

CMD ["sh", "-c", "php artisan storage:link --force && php artisan config:cache && php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
