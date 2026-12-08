FROM php:8.3-cli AS php-base

# Extensiones requeridas por Laravel; SQLite conserva la práctica 4.1 y PostgreSQL sirve a la 4.3.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libpq-dev libsqlite3-dev libxml2-dev libzip-dev \
    && docker-php-ext-install dom mbstring pdo_pgsql pdo_sqlite zip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app

FROM php-base AS build

# Composer instala dependencias de producción desde el lockfile dentro de la imagen.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --no-interaction --optimize-autoloader

COPY . .
RUN composer dump-autoload --no-dev --optimize --no-interaction

FROM php-base

# La etapa final recibe el código y vendor, pero no el ejecutable de Composer.
COPY --from=build /app /app
RUN mkdir -p /app/data \
    && chmod -R ug+rwX /app/storage /app/bootstrap/cache /app/data

EXPOSE 8000
# Servidor PHP incorporado para esta práctica; las dos instancias publican puertos distintos.
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
