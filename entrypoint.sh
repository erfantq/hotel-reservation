#!/bin/bash

if [ ! -f "vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction
fi

if [ ! -f ".env" ]; then
    echo "Creating .env file..."
    cp .env.example .env
    php artisan key:generate
fi

echo "Waiting for database connection and running migrations..."
until php artisan migrate --force; do
    echo "Database is not ready yet, retrying in 2 seconds..."
    sleep 2
done

if [ ! -f ".seeded" ]; then
    echo "Running seeders..."
    php artisan db:seed --force
    touch .seeded 
fi

exec "$@"