# Stage 1: Base
FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    unzip \
    nodejs \
    npm \
    postgresql-client \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Stage 2: Builder
FROM php:8.4-fpm as builder

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY composer.json composer.lock ./

RUN composer install --no-dev --optimize-autoloader

COPY . .

RUN php artisan key:generate --force

RUN npm ci && npm run build

# Stage 3: Production
FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    postgresql-client \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring exif pcntl bcmath gd

WORKDIR /var/www

COPY --from=builder /var/www/vendor ./vendor
COPY --from=builder /var/www/public ./public
COPY --from=builder /var/www/bootstrap ./bootstrap
COPY --from=builder /var/www/config ./config
COPY --from=builder /var/www/resources ./resources
COPY --from=builder /var/www/routes ./routes
COPY --from=builder /var/www/database ./database
COPY --from=builder /var/www/app ./app
COPY --from=builder /var/www/.env.example ./.env
COPY --from=builder /var/www/artisan ./
COPY --from=builder /var/www/composer.json ./
COPY --from=builder /var/www/package.json ./
COPY --from=builder /var/www/vite.config.js ./
COPY --from=builder /var/www/tailwind.config.js ./
COPY --from=builder /var/www/postcss.config.js ./
COPY --from=builder /var/www/jsconfig.json ./
COPY --from=builder /var/www/phpunit.xml ./

COPY --from=builder /usr/bin/composer /usr/bin/composer

RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www/storage \
    && chmod -R 755 /var/www/bootstrap/cache

# Nginx configuration
RUN apt-get update && apt-get install -y nginx && rm -rf /var/lib/apt/lists/*

COPY docker/nginx.conf /etc/nginx/conf.d/default.conf

EXPOSE 8080

CMD ["sh", "-c", "php-fpm && nginx -g 'daemon off;'"]
