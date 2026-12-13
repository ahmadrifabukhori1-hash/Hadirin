FROM php:8.2-apache

# Instal ekstensi wajib CodeIgniter 4 dan ca-certificates untuk SSL TiDB Cloud
RUN apt-get update && apt-get install -y \
    ca-certificates \
    libicu-dev \
    libzip-dev \
    unzip \
    git \
    && docker-php-ext-install intl mysqli pdo_mysql zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Aktifkan mod_rewrite Apache untuk routing CodeIgniter 4
RUN a2enmod rewrite

# Arahkan DocumentRoot Apache ke folder public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Salin Composer dari image resmi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Instal dependensi PHP untuk production
RUN composer install --no-dev --optimize-autoloader

# Atur izin folder writable untuk Apache
RUN chown -R www-data:www-data /var/www/html/writable

EXPOSE 80
