#!/bin/sh
set -eu

if [ ! -f .env ]; then
    echo "Missing .env. Run 'make setup' before starting the containers." >&2
    exit 1
fi

composer install --no-interaction --prefer-dist

# Ignore CRLF and whitespace when checking for an APP_KEY value.
has_app_key() {
    tr -d '\r' < .env | grep -Eq '^APP_KEY=.*[^[:space:]]'
}

if ! has_app_key; then
    if ! grep -Eq '^APP_KEY=' .env; then
        printf '\nAPP_KEY=\n' >> .env
    fi

    php artisan key:generate --force

    if ! has_app_key; then
        echo "Failed to initialize APP_KEY in .env." >&2
        exit 1
    fi
fi

php artisan migrate --force

exec php artisan serve --host=0.0.0.0 --port=8000
