#!/bin/bash

# Production deployment script for Heroku
# This script is executed during the postdeploy phase
# Based on successful legacy deployment pattern

set -e  # Exit on any error

echo "🚀 Starting production deployment..."

# Ensure .env exists (Heroku provides it via app.json env vars, but just in case)
php -r "file_exists('.env') || copy('.env.example', '.env');" || true

# Laravel needs base64: + 32 bytes. A plain hex from a generic secret generator is rejected.
php -r '
$key = getenv("APP_KEY") ?: "";
$valid = str_starts_with($key, "base64:")
    && strlen((string) base64_decode(substr($key, 7), true)) === 32;
exit($valid ? 0 : 1);
' || {
    echo "📝 Generating a valid Laravel application key..."
    php artisan key:generate --ansi --force || true
}

# Create storage link (required for file uploads)
echo "🔗 Creating storage link..."
php artisan storage:link || true

# Run migrations (non-destructive, safe for production)
echo "📊 Running database migrations..."
php artisan migrate --force

# Seed production database (only if ProductionSeeder exists)
echo "🌱 Seeding production database..."
php artisan db:seed --class=ProductionSeeder --force || echo "⚠️  ProductionSeeder not found, skipping..."

# Cache configuration for performance
echo "⚙️  Caching configuration..."
php artisan config:cache || true
php artisan event:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Optimize application
echo "✨ Optimizing application..."
php artisan optimize || true

echo "✅ Production deployment completed successfully!"
