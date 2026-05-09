FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev \
    libxml2-dev libzip-dev && \
    docker-php-ext-install pdo pdo_mysql mbstring zip exif bcmath

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Node.js install
COPY --from=node:22 /usr/local/lib/node_modules /usr/local/lib/node_modules
COPY --from=node:22 /usr/local/bin/node /usr/local/bin/node
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm

WORKDIR /var/www

COPY . .

RUN composer install --no-dev --optimize-autoloader && \
    npm install && npm run build && \
    chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache && \
    rm -rf node_modules
