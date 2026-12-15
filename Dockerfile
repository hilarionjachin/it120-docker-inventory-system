# Use official PHP 8.2 with Apache web server
FROM php:8.2-apache

# Install PDO MySQL extension so PHP can talk to the MySQL container
RUN docker-php-ext-install pdo pdo_mysql

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy all project files into the Apache web root
COPY . /var/www/html/

# Expose port 80 inside the container
EXPOSE 80
