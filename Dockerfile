FROM php:8.2-fpm
LABEL authors="Hristiyan Borisov"

# Install dependencies
RUN apt-get update && apt-get install -y \
    default-mysql-client \
    libxml2-dev \
    libzip-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    libicu-dev \
    zip unzip git curl \
    && docker-php-ext-configure intl \
    && docker-php-ext-install pdo pdo_mysql mysqli zip intl \
    && rm -rf /var/lib/apt/lists/*

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy all project files
COPY . .

# Install dependencies if composer.json exists
RUN if [ -f "composer.json" ]; then composer install; fi

# Fix permissions for storage and cache
RUN chmod -R 777 storage bootstrap/cache

CMD ["php-fpm"]
