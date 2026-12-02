#!/bin/sh
set -eu

mkdir -p \
    /var/www/html/storage/app/private/madeline \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/cache/locks \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

apache_port="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${apache_port}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${apache_port}>/" /etc/apache2/sites-available/000-default.conf

exec "$@"
