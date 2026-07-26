#!/usr/bin/env bash
set -e

cd /var/www

php artisan config:clear
php artisan route:clear
php artisan view:clear

# Pastikan folder storage siap
mkdir -p storage/framework/{cache,sessions,views} storage/app/public storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

# Link storage publik (abaikan jika sudah ada)
php artisan storage:link || true

# Migrasi + admin default
php artisan migrate --force
php artisan db:seed --force

# Cache config untuk production
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Starting Pendataan UMKM on port ${PORT:-8000}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
