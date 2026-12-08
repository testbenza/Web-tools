#!/bin/sh
set -eu
: "${MYSQLHOST:?MYSQLHOST required}" "${MYSQLDATABASE:?MYSQLDATABASE required}" "${MYSQLUSER:?MYSQLUSER required}" "${MYSQLPASSWORD:?MYSQLPASSWORD required}"
mkdir -p /var/www/html/storage
printf 'Require all denied\n' > /var/www/html/storage/.htaccess
chown www-data:www-data /var/www/html/storage /var/www/html/storage/.htaccess
php /var/www/html/railway-init.php
sed -i "s/Listen 80/Listen ${PORT:-8080}/" /etc/apache2/ports.conf
sed -i "s/\*:80>/\*:${PORT:-8080}>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
