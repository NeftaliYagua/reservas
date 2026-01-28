#!/bin/bash

# Production deployment script for Heroku
# This script is executed during the postdeploy phase

set -e  # Exit on any error

echo "🚀 Starting production deployment..."

# Ensure .env exists (Heroku provides it, but just in case)
php -r "file_exists('.env') || copy('.env.example', '.env');"

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    echo "📝 Generating application key..."
    php artisan key:generate --ansi --force
fi

# Build frontend assets
echo "🏗️  Building frontend assets..."
npm run build

# Put application in maintenance mode during deployment
echo "🔒 Putting application in maintenance mode..."
php artisan down || true

# Create storage link
echo "🔗 Creating storage link..."
php artisan storage:link || true

# Run migrations
echo "📊 Running database migrations..."
php artisan migrate --force

# Seed production database
echo "🌱 Seeding production database..."
php artisan db:seed --class=ProductionSeeder --force

# Clear and cache configuration
echo "⚙️  Caching configuration..."
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache

# Optimize application
echo "✨ Optimizing application..."
php artisan optimize

# Bring application back online
echo "✅ Bringing application online..."
php artisan up

echo "✅ Production deployment completed successfully!"
