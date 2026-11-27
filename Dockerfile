
# ==========================================
# STAGE 1: Build frontend assets
# ==========================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json ./

RUN npm install

COPY . .

RUN npm run build


# ==========================================
# STAGE 2: Install Laravel dependencies
# ==========================================
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-progress \
    --no-scripts

COPY . .

RUN composer dump-autoload \
    --no-dev \
    --optimize \
    --no-interaction


# ==========================================
# STAGE 3: PHP + Apache
# ==========================================
FROM php:8.2-apache

WORKDIR /var/www/html

# Install required PHP extensions
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    libonig-dev \
    unzip \
    && docker-php-ext-install \
       mbstring \
       intl \
       zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache document root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Configure Render port
RUN sed -ri 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf

# Copy Laravel project
COPY . .

# Copy Composer dependencies
COPY --from=vendor /app/vendor ./vendor

# Copy Vite production assets
COPY --from=frontend /app/public/build ./public/build

# Create Laravel runtime directories
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

CMD ["apache2-foreground"]
