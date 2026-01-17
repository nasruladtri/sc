# Use PHP 8.0 with Apache
FROM php:8.0-apache

# Install mysqli extension
# MySQL extension removed as database is no longer used
# RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite (optional, but good practice)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Expose port 80
EXPOSE 80
