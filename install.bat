@echo off
REM Installation Script untuk Sistem Distribusi Hasil Panen
REM Untuk Windows Command Prompt

echo.
echo ================================================
echo Sistem Distribusi Hasil Panen - Installation
echo ================================================
echo.

echo [1/6] Checking PHP Installation...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP is not installed or not in PATH
    exit /b 1
)
echo OK - PHP found

echo.
echo [2/6] Checking Composer Installation...
composer -v >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer is not installed or not in PATH
    exit /b 1
)
echo OK - Composer found

echo.
echo [3/6] Installing PHP Dependencies...
composer install
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed
    exit /b 1
)
echo OK - Dependencies installed

echo.
echo [4/6] Setting up Environment File...
if exist .env (
    echo .env file already exists
) else (
    copy .env.example .env
    echo OK - .env file created
)

echo.
echo [5/6] Generating Application Key...
php artisan key:generate
if %errorlevel% neq 0 (
    echo ERROR: Key generation failed
    exit /b 1
)
echo OK - Application key generated

echo.
echo [6/6] Running Database Migrations...
echo.
echo IMPORTANT: Make sure MySQL is running and configured in .env file
echo Database should be: distribusi_panen
echo.
php artisan migrate
if %errorlevel% neq 0 (
    echo WARNING: Migration may have failed. Check your database configuration.
) else (
    echo OK - Migrations completed
)

echo.
echo ================================================
echo Installation Complete!
echo ================================================
echo.
echo To start the application, run:
echo   php artisan serve
echo.
echo Then open http://localhost:8000 in your browser
echo.
echo Default Credentials:
echo   Role: Petani/Pengepul
echo   Create a new account during registration
echo.
pause
