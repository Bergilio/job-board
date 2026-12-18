#!/usr/bin/env bash
# -------------------------------------------------------------------
# docker_run.sh — Entrypoint script for LBAW Laravel + Nginx container
#
# This script prepares Laravel’s caches for production
# and starts both PHP-FPM (background) and Nginx (foreground).
# -------------------------------------------------------------------
set -euo pipefail

cd /var/www

# Ensure Laravel runtime directories exist
mkdir -p storage/framework/{cache,sessions,views} bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Clear and cache Laravel configuration for faster boot
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear || echo "Aviso: Falha ao dar clear a cache"

# Rebuild optimized caches
php artisan config:cache || echo "Aviso: Falha ao criar cache de config"
php artisan route:cache || echo "Aviso: Falha ao criar cache de rotas"
php artisan view:cache || echo "Aviso: Falha ao criar cache de views"

# Start PHP-FPM in background
php-fpm -D

# Start nginx in foreground (keeps container alive)
exec nginx -g "daemon off;"