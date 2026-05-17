FROM php:8.2-apache

RUN docker-php-ext-install mysqli

RUN a2enmod rewrite

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

# Dangerous misconfiguration
RUN echo "ServerTokens Full" >> /etc/apache2/apache2.conf
RUN echo "ServerSignature On" >> /etc/apache2/apache2.conf

# Enable directory listing
RUN sed -i 's/Options Indexes FollowSymLinks/Options Indexes FollowSymLinks/g' /etc/apache2/apache2.conf
