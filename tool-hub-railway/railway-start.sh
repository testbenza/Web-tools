#!/bin/sh
set -eu
: "${MYSQLHOST:?MYSQLHOST required}" "${MYSQLDATABASE:?MYSQLDATABASE required}" "${MYSQLUSER:?MYSQLUSER required}" "${MYSQLPASSWORD:?MYSQLPASSWORD required}"
mkdir -p /var/www/html/storage
printf 'Require all denied\n' > /var/www/html/storage/.htaccess
chown www-data:www-data /var/www/html/storage /var/www/html/storage/.htaccess
php /var/www/html/railway-init.php
port="${PORT:-8080}"
case "$port" in ""|*[!0-9]*) echo "Invalid PORT" >&2; exit 1;; esac
printf "Listen %s\n" "$port" > /etc/apache2/ports.conf
sed -i -E "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
