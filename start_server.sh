#!/bin/bash

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "PHP is not installed. Please install PHP to run this project."
    exit 1
fi

# Start PHP built-in server
echo "Starting PHP server on http://localhost:8000"
cd "$(dirname "$0")"
php -S localhost:8000

