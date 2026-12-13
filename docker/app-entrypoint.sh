#!/bin/sh
set -eu

if [ ! -f .env ]; then
    echo "Missing .env. Run 'make setup' before starting the containers." >&2
    exit 1
fi

composer install --no-interaction --prefer-dist

# Parse .env so quoted, whitespace-only, and CRLF values are checked correctly.
has_app_key() {
    php -r '
        require "vendor/autoload.php";
        $variables = \Dotenv\Dotenv::parse(file_get_contents(".env"));
        exit(isset($variables["APP_KEY"]) && trim($variables["APP_KEY"]) !== "" ? 0 : 1);
    '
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
