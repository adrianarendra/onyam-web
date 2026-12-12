#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"

# Sesuaikan port Apache dengan variabel PORT dinamis dari Render.
printf "Listen %s\n" "${PORT}" > /etc/apache2/ports.conf
sed -i -E "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "${DB_PATH}")"
    touch "${DB_PATH}"
    chown -R www-data:www-data "$(dirname "${DB_PATH}")"
fi

php artisan storage:link --force || true
php artisan migrate --force
php artisan db:seed --force

# Buat akun admin awal lewat env vars bila diisi (berguna di Render Free yang tidak punya shell interaktif).
if [ -n "${ONYAM_ADMIN_EMAIL:-}" ] && [ -n "${ONYAM_ADMIN_PASSWORD:-}" ]; then
    php -r '
        require "/var/www/html/vendor/autoload.php";
        $app = require "/var/www/html/bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        App\Models\User::firstOrCreate(
            ["email" => getenv("ONYAM_ADMIN_EMAIL")],
            [
                "name" => getenv("ONYAM_ADMIN_NAME") ?: "Admin D.ONYAM",
                "password" => getenv("ONYAM_ADMIN_PASSWORD"),
            ]
        );
    '
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components || true

exec apache2-foreground
