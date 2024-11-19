# Use PHP 8.1 image
FROM php:8.1-fpm

# Install necessary extensions and tools
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    libgd-dev \
    unzip \
    && docker-php-ext-install pdo pdo_mysql zip gd


RUN apt-get update && apt-get install -y libmagickwand-dev && pecl install imagick && docker-php-ext-enable imagick


# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set the working directory
WORKDIR /var/www/html

# Copy Laravel files to the container
COPY . .

# Install Laravel dependencies
RUN composer install --ignore-platform-reqs

# Set permissions for Laravel storage and cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 9000 for PHP-FPM
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
