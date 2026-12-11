# 1. Usamos PHP 8.4 (Render indicó que lo necesitas)
FROM php:8.4-fpm-alpine

# 2. Instalamos dependencias y Node.js (usando el paquete nativo de Alpine, es más rápido y estable)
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

# 3. Copiamos Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# 4. Configuramos el directorio de trabajo
WORKDIR /var/www/html

# 5. Copiamos el proyecto
COPY . .

# 6. Preparamos el entorno para Composer
RUN cp .env.example .env
ENV COMPOSER_ALLOW_SUPERUSER=1

# 7. Instalamos dependencias y compilamos assets
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts --ignore-platform-reqs \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && npm install \
    && npm run build

# 8. Exponemos el puerto
EXPOSE 8000

# 9. Comando de inicio
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000
