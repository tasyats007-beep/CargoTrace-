FROM php:8.0-apache

# Redirect Debian 11 (Bullseye EOL) apt sources to archive.debian.org and install dependencies + ca-certificates
RUN printf "deb http://archive.debian.org/debian/ bullseye main\ndeb http://archive.debian.org/debian-security/ bullseye-security main\ndeb http://archive.debian.org/debian/ bullseye-updates main\n" > /etc/apt/sources.list \
    && printf 'Acquire::Check-Valid-Until "false";\n' > /etc/apt/apt.conf.d/99no-check-valid-until \
    && apt-get update && apt-get install -y --no-install-recommends \
    unzip \
    libzip-dev \
    libonig-dev \
    ca-certificates \
    && docker-php-ext-install pdo_mysql mbstring bcmath zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Install Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for build cache
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Copy application source
COPY . .

# Optimize autoloader without dev dependencies
RUN composer dump-autoload --optimize --no-dev

# Configure Apache DocumentRoot to /var/www/html/public and allow .htaccess
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/cargotrace-entrypoint
RUN chmod +x /usr/local/bin/cargotrace-entrypoint

EXPOSE 10000

ENTRYPOINT ["cargotrace-entrypoint"]
