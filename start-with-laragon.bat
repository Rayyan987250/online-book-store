@echo off
REM Start server using Laragon's PHP (which has MySQL drivers enabled)

echo ========================================
echo   Online Book Store - Laragon Setup
echo ========================================
echo.

REM Set Laragon PHP path (adjust version if needed)
set PHP_PATH=D:\laragon\bin\php\php-8.2.0-Win32-vs16-x64
set MYSQL_PATH=D:\laragon\bin\mysql\mysql-8.0.30-winx64\bin

REM Check if Laragon PHP exists
if not exist "%PHP_PATH%\php.exe" (
    echo [ERROR] Laragon PHP not found at: %PHP_PATH%
    echo.
    echo Please check your Laragon installation path.
    echo Common paths:
    echo   D:\laragon\bin\php\php-8.2.0-Win32-vs16-x64
    echo   D:\laragon\bin\php\php-8.1.10-Win32-vs16-x64
    echo   D:\laragon\bin\php\php-8.0.23-Win32-vs16-x64
    echo.
    echo To find your PHP version:
    echo 1. Open D:\laragon\bin\php\
    echo 2. Look for a folder like "php-8.x.x-Win32-vs16-x64"
    echo 3. Update this batch file with the correct path
    echo.
    pause
    exit /b 1
)

echo [OK] Using Laragon PHP: %PHP_PATH%
"%PHP_PATH%\php.exe" -v | findstr /C:"PHP"
echo.

REM Add to PATH temporarily
set PATH=%PHP_PATH%;%MYSQL_PATH%;%PATH%

REM Test database connection
echo Testing database connection...
echo.
"%PHP_PATH%\php.exe" test-connection.php
echo.

REM If test passed, start server
echo.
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

"%PHP_PATH%\php.exe" -S localhost:8000 -t public public/router.php
