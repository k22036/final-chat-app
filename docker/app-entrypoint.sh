#!/bin/sh
set -eu

if [ ! -f .env ]; then
    echo "Missing .env. Run 'make setup' before starting the containers." >&2
    exit 1
fi

composer install --no-interaction --prefer-dist

if ! grep -Eq '^APP_KEY=.+$' .env; then
    php artisan key:generate --force
fi

php artisan migrate --force

exec php artisan serve --host=0.0.0.0 --port=8000
