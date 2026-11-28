# Base image: official PHP 8.4, CLI variant, on Alpine Linux (small)
FROM php:8.4-cli-alpine

# System libraries needed to compile PHP extensions + git/unzip for Composer
RUN apk add --no-cache postgresql-dev icu-dev libzip-dev git unzip \
    && docker-php-ext-install pdo_pgsql intl zip

# Copy the Composer binary from the official Composer image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Working directory inside the container (our code will be mounted here)
WORKDIR /app

# Default command: PHP built-in web server, serving Symfony's public/ folder
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]