#!/bin/sh
set -eu

cd /var/www/html

CACHE_DIR="${COMPOSER_CACHE_DIR:-/tmp/composer}"

if [ ! -f .env ]; then
    cp .env.example .env
fi

composer_install_dist() {
    composer install --prefer-dist --no-interaction --no-progress
}

if ! composer_install_dist; then
    echo "composer install failed; clearing cache and retrying..." >&2
    composer clear-cache
    rm -rf "${CACHE_DIR:?}/"* || true
    composer_install_dist || {
        echo "falling back to --prefer-source to avoid broken zip archives..." >&2
        composer install --prefer-source --no-interaction --no-progress
    }
fi

if [ -z "${APP_KEY:-}" ]; then
    current_key="$(awk -F= '/^APP_KEY=/{print $2}' .env | tail -n 1)"
    if [ -z "$current_key" ]; then
        php artisan key:generate --ansi --force
    fi
fi

exec php-fpm
