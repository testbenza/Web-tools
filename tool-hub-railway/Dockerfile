FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite && sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf
COPY . /var/www/html/
COPY railway-start.sh /usr/local/bin/railway-start
RUN mkdir -p /var/www/html/storage && chmod +x /usr/local/bin/railway-start && chown -R www-data:www-data /var/www/html/storage
ENV PORT=8080
EXPOSE 8080
CMD ["/usr/local/bin/railway-start"]
