#!/bin/bash

# Production deployment script for Heroku
# This script is executed during the postdeploy phase

set -e  # Exit on any error

echo "🚀 Starting production deployment..."

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    echo "📝 Generating application key..."
    php artisan key:generate --force
fi

# Run migrations
echo "📊 Running database migrations..."
php artisan migrate --force

# Seed production database
echo "🌱 Seeding production database..."
php artisan db:seed --class=ProductionSeeder --force

# Clear and cache configuration
echo "⚙️  Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize application
echo "✨ Optimizing application..."
php artisan optimize

echo "✅ Production deployment completed successfully!"
