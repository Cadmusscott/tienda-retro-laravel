FROM php:8.4-fpm-alpine

# Instalamos dependencias del sistema y extensiones de PHP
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

# Creamos .env temporal y permitimos Composer como root
ENV APP_ENV=production
ENV COMPOSER_ALLOW_SUPERUSER=1

# Instalamos PHP, Node y COMPILAMOS VITE
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts --ignore-platform-reqs \
    && npm install \
    && npm run build \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Exponemos el puerto
EXPOSE 8000

# Comando de inicio: Migramos y arrancamos en el puerto de Railway
CMD php artisan config:cache && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT
