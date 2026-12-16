#!/usr/bin/env bash
# Container entrypoint: prepare writable dirs, apply migrations, start Apache.
set -euo pipefail

PORT="${PORT:-80}"

# Container hosts (Render, Koyeb, Fly, ...) pass the port to listen on via $PORT.
sed -i "s/^Listen 80\$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Apache runs as www-data and needs to write logs, cache, sessions and published assets.
mkdir -p /app/runtime /app/frontend/runtime /app/backend/runtime \
         /app/frontend/web/assets /app/backend/web/assets
chown -R www-data:www-data /app/runtime /app/frontend/runtime /app/backend/runtime \
         /app/frontend/web/assets /app/backend/web/assets

cd /app

# Migrations are idempotent: on later boots Yii reports "No new migrations found".
# Retry while a freshly provisioned database is still starting up.
if [ "${RUN_MIGRATIONS:-1}" = "1" ]; then
    echo "==> Applying database migrations"
    attempt=1
    until php yii migrate --migrationPath=@yii/rbac/migrations --interactive=0 \
          && php yii migrate --interactive=0; do
        if [ "${attempt}" -ge 15 ]; then
            echo "==> Migrations failed, giving up" >&2
            exit 1
        fi
        attempt=$((attempt + 1))
        echo "==> Database not ready / migration failed, retrying (${attempt}/15)"
        sleep 4
    done
    echo "==> Migrations OK"
fi

echo "==> Starting Apache on port ${PORT}"
exec apache2-foreground
