#!/bin/bash

# Installation Script untuk Sistem Distribusi Hasil Panen
# Untuk Linux/Mac

echo ""
echo "================================================"
echo "Sistem Distribusi Hasil Panen - Installation"
echo "================================================"
echo ""

echo "[1/6] Checking PHP Installation..."
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP is not installed"
    exit 1
fi
echo "OK - PHP found"

echo ""
echo "[2/6] Checking Composer Installation..."
if ! command -v composer &> /dev/null; then
    echo "ERROR: Composer is not installed"
    exit 1
fi
echo "OK - Composer found"

echo ""
echo "[3/6] Installing PHP Dependencies..."
composer install
if [ $? -ne 0 ]; then
    echo "ERROR: Composer install failed"
    exit 1
fi
echo "OK - Dependencies installed"

echo ""
echo "[4/6] Setting up Environment File..."
if [ -f .env ]; then
    echo ".env file already exists"
else
    cp .env.example .env
    echo "OK - .env file created"
fi

echo ""
echo "[5/6] Generating Application Key..."
php artisan key:generate
if [ $? -ne 0 ]; then
    echo "ERROR: Key generation failed"
    exit 1
fi
echo "OK - Application key generated"

echo ""
echo "[6/6] Running Database Migrations..."
echo ""
echo "IMPORTANT: Make sure MySQL is running and configured in .env file"
echo "Database should be: distribusi_panen"
echo ""
php artisan migrate
if [ $? -ne 0 ]; then
    echo "WARNING: Migration may have failed. Check your database configuration."
else
    echo "OK - Migrations completed"
fi

echo ""
echo "================================================"
echo "Installation Complete!"
echo "================================================"
echo ""
echo "To start the application, run:"
echo "  php artisan serve"
echo ""
echo "Then open http://localhost:8000 in your browser"
echo ""
echo "Default Credentials:"
echo "  Role: Petani/Pengepul"
echo "  Create a new account during registration"
echo ""
