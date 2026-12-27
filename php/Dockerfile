FROM php:8.5-fpm

# Install dependencies needed for extensions
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    libpq-dev \
    unzip \
    libwebp-dev \
    libmagickwand-dev --no-install-recommends \
    && rm -rf /var/lib/apt/lists/*

# Configure and install gd extension
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp

# PHP extensions for Laravel
RUN docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_pgsql \
    pgsql \
    bcmath \
    pcntl \
    iconv \
    soap \
    exif \
    intl \
    zip \
    gd

# Install imagick and redis from pecl
RUN pecl install imagick redis \
    && docker-php-ext-enable imagick redis

# Install xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /app
