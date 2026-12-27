# Partimos de la imagen php en su versión 7.4
FROM php:7.3-fpm

# Copiamos los archivos package.json composer.json y composer-lock.json a /var/www/
COPY composer*.json /var/www/

# Nos movemos a /var/www/
WORKDIR /var/www/

RUN mkdir -p database/seeds database/factories storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Actualizar repositorios de Debian Bullseye archivados
RUN rm -rf /var/lib/apt/lists/* \
    && apt-get clean \
    && printf '%s\n' \
       'deb http://archive.debian.org/debian bullseye main' \
       'deb http://archive.debian.org/debian-security bullseye-security main' \
       > /etc/apt/sources.list \
    && echo 'Acquire::Check-Valid-Until "false";' \
       > /etc/apt/apt.conf.d/99no-check-valid-until \
    && apt-get update \
    && apt-get install -y --no-install-recommends \
        build-essential \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libonig-dev \
        locales \
        zip \
        jpegoptim \
        optipng \
        pngquant \
        gifsicle \
        vim \
        git \
        curl \
    && rm -rf /var/lib/apt/lists/*

# Instalamos extensiones de PHP
RUN docker-php-ext-install pdo_mysql zip exif pcntl

# Configuramos GD para PHP 7.3
RUN docker-php-ext-configure gd \
    --with-freetype-dir=/usr/include/ \
    --with-jpeg-dir=/usr/include/

# Instalamos GD
RUN docker-php-ext-install gd

# Instalamos composer
RUN curl -sS https://getcomposer.org/installer | php -- --2.2 --install-dir=/usr/local/bin --filename=composer

# Instalamos dependendencias de composer
RUN composer install --no-ansi --no-dev --no-interaction --no-progress --optimize-autoloader --no-scripts

# Copiamos todos los archivos de la carpeta actual de nuestra
# computadora (los archivos de laravel) a /var/www/
COPY . /var/www/

# Exponemos el puerto 9000 a la network
EXPOSE 9000

# Corremos el comando php-fpm para ejecutar
CMD php-fpm
