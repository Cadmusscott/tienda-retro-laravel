FROM php:8.4-fpm-alpine

# Instalamos dependencias del sistema, PHP y Node.js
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
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_sqlite mbstring exif pcntl bcmath gd

# Copiamos Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

# Copiamos el proyecto
COPY . .

# Variables de entorno para Composer
ENV COMPOSER_ALLOW_SUPERUSER=1

# Instalamos dependencias de PHP
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts --ignore-platform-reqs

# Instalamos Node y COMPILAMOS VITE explícitamente
RUN npm install && npm run build

# Ajustamos permisos para que Laravel pueda escribir
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache public/build

# Exponemos el puerto
EXPOSE 8000

# El comando de inicio (eliminamos el config:cache para que no haya problemas de variables)
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
