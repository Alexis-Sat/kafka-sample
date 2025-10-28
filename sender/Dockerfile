# Используйте официальный образ PHP
FROM php:8.2-fpm

# Установите зависимости для Laravel и rdkafka
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    librdkafka-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Установите PECL rdkafka
RUN pecl install rdkafka && docker-php-ext-enable rdkafka

# Установите Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установите рабочую директорию
WORKDIR /var/www/html

# Скопируйте исходный код приложения
COPY . .

# Установите зависимости PHP (composer.lock должен быть рядом)
RUN composer install --no-dev --optimize-autoloader

# Установите права доступа
RUN chown -R www-data:www-data /var/www/html

# Укажите команду по умолчанию (может быть перезаписана в docker-compose)
# CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=80"]