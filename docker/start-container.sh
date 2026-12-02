#!/bin/sh
set -eu

mkdir -p /var/www/html/storage/app/private/madeline
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

apache_port="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${apache_port}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${apache_port}>/" /etc/apache2/sites-available/000-default.conf

exec "$@"
