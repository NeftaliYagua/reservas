#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
php -r 'file_exists(".env") || copy(".env.example", ".env");'
eval "$(php scripts/ensure-app-key.php --export)"
php artisan storage:link
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
