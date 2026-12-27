#!/usr/bin/env bash
set -e

BRANCH="${1:-master}"

cd "$(dirname "$0")/.."

echo "Menarik perubahan terbaru dari origin/$BRANCH..."
git fetch origin "$BRANCH"
git reset --hard "origin/$BRANCH"

echo "Memastikan dependency production terpasang..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Menjalankan migrasi database..."
php artisan migrate --force

echo "Membangun ulang cache..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

echo "Deploy selesai."
