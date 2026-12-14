FROM php:8.3-cli
RUN apt-get update && apt-get install -y git unzip libpq-dev libzip-dev libpng-dev libonig-dev libxml2-dev nodejs npm && docker-php-ext-install pdo pdo_pgsql pdo_mysql zip gd mbstring xml
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader && npm install && npm run build && chmod +x start.sh
CMD ./start.sh
