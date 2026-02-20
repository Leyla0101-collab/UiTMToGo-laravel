#!/bin/sh
set -e

echo "Running migrations..."
php artisan migrate --force

echo "Creating storage link..."
php artisan storage:link || true

echo "Caching config..."
php artisan config:cache

echo "Configuring nginx for port ${PORT:-8000}..."
sed "s/PORT_PLACEHOLDER/${PORT:-8000}/" /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

echo "Starting PHP-FPM..."
php-fpm -D

echo "Starting nginx..."
nginx -g "daemon off;"
