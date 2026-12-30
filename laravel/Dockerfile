FROM composer:2 AS packages
WORKDIR /src
COPY composer.json composer.lock ./
COPY app ./app
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader

FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install pdo_pgsql && rm -rf /var/lib/apt/lists/* \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && printf 'upload_max_filesize=10M\npost_max_size=55M\nmemory_limit=256M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/arsiva.ini" \
 && sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:${PORT}>/;s!/var/www/html!/var/www/html/public!' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html/public>\nOptions -Indexes\nFallbackResource /index.php\n</Directory>\n' > /etc/apache2/conf-enabled/arsiva.conf
WORKDIR /var/www/html
COPY --from=packages /src/vendor ./vendor
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
 && chown -R www-data:www-data storage bootstrap/cache
ENV PORT=8080 APP_ENV=production APP_DEBUG=false DB_CONNECTION=pgsql SESSION_DRIVER=file CACHE_STORE=file LOG_CHANNEL=stderr QUEUE_CONNECTION=sync
EXPOSE 8080
CMD ["sh","-ec","test -n \"$APP_KEY\" && test -n \"$DB_URL\" || exit 1; php artisan migrate --force; chown -R www-data:www-data storage bootstrap/cache; exec apache2-foreground"]
