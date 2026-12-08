# Use the official PHP image with Apache
FROM php:8.2-apache

# Install mysqli and PDO MySQL extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli pdo_mysql

# Use PHP's production settings (hides errors from visitors)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Copy application files to the web server root
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html

# Give Apache permission to read/write files
RUN chown -R www-data:www-data /var/www/html

# Enable Apache mod_rewrite (optional, useful for routing)
RUN a2enmod rewrite

# Bind Apache to Render's $PORT (defaults to 80 locally) and start in foreground
CMD ["sh", "-c", "PORT_NUM=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT_NUM}/g\" /etc/apache2/ports.conf && sed -i \"s/:80>/:${PORT_NUM}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]