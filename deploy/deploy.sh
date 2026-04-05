#!/usr/bin/env bash
# Run on the server after `git pull`, from the application root (e.g. /var/www/yourapp).
# Usage: bash deploy/deploy.sh
set -euo pipefail

cd "$(dirname "$0")/.."

echo "Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Building frontend assets..."
if command -v npm >/dev/null 2>&1; then
  npm ci
  npm run build
else
  echo "npm not found; build assets elsewhere or install Node.js on the server."
fi

echo "Running migrations..."
php artisan migrate --force

echo "Caching config, routes, views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Done. Reload PHP-FPM if needed: sudo systemctl reload php8.4-fpm"
