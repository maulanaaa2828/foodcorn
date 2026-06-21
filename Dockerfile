# Menggunakan PHP 8.4 dengan Apache (Kompatibel dengan Laravel 13)
FROM php:8.4-apache

# 1. Install dependensi sistem yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    libzip-dev

# 2. Bersihkan cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# 3. Install ekstensi PHP (PDO MySQL sangat penting untuk database)
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# 4. Aktifkan Apache mod_rewrite agar route Laravel berfungsi
RUN a2enmod rewrite

# 5. Pasang Composer versi terbaru
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 6. Atur DocumentRoot Apache ke folder 'public' milik Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Set working directory
WORKDIR /var/www/html
