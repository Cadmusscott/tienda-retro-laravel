# Usamos una imagen oficial de PHP con FPM
FROM php:8.3-fpm-alpine

# Instalamos dependencias del sistema y extensiones de PHP necesarias para Laravel
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    sqlite-dev \
    && docker-php-ext-install pdo pdo_sqlite mbstring exif pcntl bcmath gd

# Instalamos Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Establecemos el directorio de trabajo
WORKDIR /var/www/html

# Copiamos el proyecto
COPY . .

WORKDIR /var/www/html

# Copiamos el proyecto
COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1

# Instalamos dependencias de PHP (sin scripts para evitar fallos por falta de .env)
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && npm install \
    && npm run build

# Exponemos el puerto 8000
EXPOSE 8000

# Comando de inicio: migramos y servimos la app
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000
