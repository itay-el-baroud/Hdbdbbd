FROM php:8.2-apache
RUN a2enmod rewrite
RUN sed -i 's/80/10000/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf
COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html && chmod -R 775 /var/www/html/uploads
EXPOSE 10000
