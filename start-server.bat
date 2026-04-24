@echo off
REM Quick Start Script for Online Book Store
REM This script starts the PHP development server

echo ========================================
echo   Online Book Store - Starting Server
echo ========================================
echo.

REM Check if PHP is installed
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP is not installed or not in PATH
    echo Please install PHP 8.0 or higher
    echo Download from: https://windows.php.net/download/
    pause
    exit /b 1
)

echo [OK] PHP is installed
php -v | findstr /C:"PHP"
echo.

REM Check if MySQL is running
echo Checking MySQL connection...
php -r "try { new PDO('mysql:host=localhost', 'root', ''); echo '[OK] MySQL is running\n'; } catch (Exception $e) { echo '[WARNING] Cannot connect to MySQL\n'; echo 'Make sure MySQL is running (XAMPP or MySQL service)\n'; }"
echo.

REM Start the server
echo Starting PHP development server...
echo.
echo Server will be available at:
echo   http://localhost:8000
echo.
echo Admin Login:
echo   Username: admin
echo   Password: password
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

php -S localhost:8000 -t public public/router.php
