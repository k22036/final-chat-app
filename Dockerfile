FROM node:20-bookworm-slim AS node
FROM composer:2 AS composer
FROM php:8.2-cli-bookworm

COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules
COPY --from=composer /usr/bin/composer /usr/local/bin/composer

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev libpq-dev libxml2-dev libzip-dev unzip git \
    && docker-php-ext-install -j"$(nproc)" curl dom pdo_pgsql pcntl xml xmlwriter zip \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

ENV COMPOSER_CACHE_DIR=/tmp/composer-cache

# These paths are backed by named volumes in Compose and need to be writable
# by the host user's UID used for the development services.
RUN mkdir -p vendor node_modules bootstrap/cache /tmp/composer-cache /tmp/npm-cache \
    && chmod 0777 vendor node_modules bootstrap/cache /tmp/composer-cache /tmp/npm-cache \
    && ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -s ../lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

EXPOSE 8000 5173
