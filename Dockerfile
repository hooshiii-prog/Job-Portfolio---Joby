# For Render.com (free web service). Put this file in the project root.
# Use the same PHP version as on your computer (run: php -v). Change 8.4 below if yours differs, e.g. 8.3 or 8.5.
FROM php:8.4-apache
RUN apt-get update && apt-get install -y git unzip libzip-dev libicu-dev && docker-php-ext-install zip intl bcmath \
 && a2enmod rewrite && rm -rf /var/lib/apt/lists/*
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && chown -R www-data:www-data storage bootstrap/cache
# Render sends traffic to port 10000
RUN sed -ri 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf && sed -ri 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf
EXPOSE 10000
CMD ["sh","-c","php artisan config:cache && php artisan route:cache && php artisan view:cache && apache2-foreground"]
