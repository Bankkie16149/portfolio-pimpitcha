FROM php:8.4-apache

# Install system dependencies and PostgreSQL / image extensions required by Laravel + Supabase
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip gd opcache \
    && a2enmod rewrite headers \
    && printf "upload_max_filesize=12M\npost_max_size=16M\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/99-uploads.ini \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Point Apache DocumentRoot to Laravel's public/ directory and allow .htaccess overrides
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist --optimize-autoloader

# Copy application source
COPY . .

# Finish autoloading & ensure writable storage/cache directories for Apache (www-data)
RUN composer dump-autoload --optimize \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

# Configure Apache to listen on Render's dynamic $PORT (defaults to 8000) and cache Laravel config/routes
CMD sh -c "sed -ri \"s/Listen 80/Listen \${PORT:-8000}/g\" /etc/apache2/ports.conf && sed -ri \"s/:80>/:\${PORT:-8000}>/g\" /etc/apache2/sites-available/000-default.conf && php artisan config:cache && php artisan route:cache && exec apache2-foreground"
