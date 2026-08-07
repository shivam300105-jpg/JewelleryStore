#!/usr/bin/env bash
echo "Caching config..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Linking storage..."
php artisan storage:link

echo "Running migrations..."
php artisan migrate --force