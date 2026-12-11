# Usamos una imagen oficial de PHP con FPM
FROM php:8.3-fpm-alpine

# Instalamos dependencias del sistema y extensiones de PHP necesarias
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

# Instalamos Composer usando el script oficial (más confiable que apk)
ADD https://getcomposer.org/installer ./composer-setup.php
RUN php ./composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && rm ./composer-setup.php

# Establecemos el directorio de trabajo
WORKDIR /var/www/html

# Copiamos el proyecto
COPY . .

# Creamos un .env temporal para que Composer pueda ejecutar los scripts de Laravel sin errores
RUN cp .env.example .env

# Instalamos dependencias de PHP (con --no-scripts y --ignore-platform-reqs para evitar fallos)
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts --ignore-platform-reqs \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && npm install \
    && npm run build

# Exponemos el puerto 8000
EXPOSE 8000

# Comando de inicio: migramos y servimos la app
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000
