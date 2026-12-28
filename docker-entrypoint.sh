#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure writable directories exist at runtime
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs storage/app/private/documents bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Auto-detect Postgres when DATABASE_URL is provided (e.g. Neon / Supabase on Vercel)
if [ -n "${DATABASE_URL:-}" ] && [ -z "${DB_CONNECTION:-}" ]; then
    export DB_CONNECTION=pgsql
fi

# Default to SQLite in /tmp if no external DB is configured
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    export DB_CONNECTION=sqlite
    export DB_DATABASE="${DB_DATABASE:-/tmp/uninexus.sqlite}"
    if [ ! -f "$DB_DATABASE" ]; then
        touch "$DB_DATABASE"
    fi
    chown www-data:www-data "$DB_DATABASE"
    chmod 664 "$DB_DATABASE"
fi

# Run migrations and seed demo accounts if database is empty
php artisan migrate --force --no-interaction || true
php -r '
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
if (Illuminate\Support\Facades\Schema::hasTable("users") && App\Models\User::count() === 0) {
    Illuminate\Support\Facades\Artisan::call("db:seed", ["--force" => true]);
}
' || true

# Fix SQLite ownership again after root ran artisan migrate/seed
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ -f "${DB_DATABASE:-}" ]; then
    chown www-data:www-data "$DB_DATABASE"
    chmod 664 "$DB_DATABASE"
fi

# Support custom PORT env var if set (default: 80)
if [ -n "${PORT:-}" ] && [ "$PORT" != "80" ]; then
    sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
fi

# Start Apache in foreground
exec apache2-foreground
