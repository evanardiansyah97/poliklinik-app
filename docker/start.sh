#!/bin/sh
set -e

PORT="${PORT:-8080}"

echo "Starting Poliklinik App on port ${PORT}..."

# Ensure storage symlink exists
php artisan storage:link || true

# Run database migrations automatically
echo "Running migrations..."
php artisan migrate --force

# Optional one-time seeding (set RUN_SEED=true in Railway variables only for initial deploy)
if [ "${RUN_SEED}" = "true" ]; then
    echo "Running database seeder..."
    php artisan db:seed --force || true
fi

# Cache configuration, routes, and views for better performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Launching server on 0.0.0.0:${PORT}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT}"
