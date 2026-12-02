#!/bin/sh

LISTEN_PORT="${PORT:-80}"
case "$LISTEN_PORT" in
    ''|*[!0-9]*)
        echo "Warning: invalid PORT '${LISTEN_PORT}', falling back to 80." >&2
        LISTEN_PORT=80
        ;;
esac

if [ "$LISTEN_PORT" != "80" ]; then
    echo "Configuring Nginx to listen on port ${LISTEN_PORT}..."
    for conf in /opt/docker/etc/nginx/vhost.conf /opt/docker/etc/nginx/vhost.ipv6/*.conf /opt/docker/etc/nginx/conf.d/*.conf; do
        if [ -f "$conf" ]; then
            sed -i -E "s/(listen[[:space:]]+(\[::\]:)?)80([[:space:];])/\1${LISTEN_PORT}\3/g" "$conf"
        fi
    done
fi

export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"

echo "Caching config and routes..."
php artisan config:cache || echo "Warning: config:cache failed, continuing startup."
php artisan route:cache || echo "Warning: route:cache failed, continuing startup."

if [ ! -L /app/public/storage ]; then
    echo "Linking storage..."
    php artisan storage:link || echo "Warning: storage:link failed, continuing startup."
fi

mkdir -p /app/storage/app/public /app/storage/framework/sessions /app/storage/framework/views /app/storage/framework/cache /app/storage/logs /app/bootstrap/cache
touch /app/storage/logs/laravel.log
chown -R application:application /app/storage /app/bootstrap/cache || true
chmod -R 775 /app/storage /app/bootstrap/cache || true

# Run migrations in the background with retries so Nginx/PHP-FPM bind immediately on wake-up
# and a slow/waking database cannot abort web server startup.
(
    attempt=1
    max_attempts=5
    while [ "$attempt" -le "$max_attempts" ]; do
        echo "Running migrations (attempt ${attempt}/${max_attempts})..."
        if php artisan migrate --force; then
            echo "Migrations completed successfully."
            exit 0
        fi
        echo "Migration attempt ${attempt} failed; retrying in 5s..."
        attempt=$((attempt + 1))
        sleep 5
    done
    echo "WARNING: Migrations did not succeed after ${max_attempts} attempts; web server remains running." >&2
) &

echo "Starting Nginx and PHP-FPM on port ${LISTEN_PORT}..."
exec /entrypoint supervisord