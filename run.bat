@echo off
setlocal
title VaxiCare - Vaccination Management System
cd /d "%~dp0"

rem ---------------------------------------------------------------------------
rem VaxiCare launcher (Windows + XAMPP)
rem 1. Finds XAMPP PHP/MySQL (default C:\xampp).
rem 2. Creates the demo database on first run (existing data is kept).
rem 3. Starts the app at http://localhost:8080 and opens your browser.
rem ---------------------------------------------------------------------------

set "XAMPP=C:\xampp"
if not exist "%XAMPP%\php\php.exe" (
    echo XAMPP was not found at %XAMPP%.
    echo Install XAMPP 8.2 ^(PHP 8.2 + MariaDB/MySQL^) from https://www.apachefriends.org
    echo then double-click run.bat again.
    pause
    exit /b 1
)

echo Starting MySQL if it is not already running...
"%XAMPP%\mysql\bin\mysqladmin.exe" -u root ping >nul 2>&1
if errorlevel 1 (
    start "VaxiCare MySQL" /min "%XAMPP%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP%\mysql\bin\my.ini"
    echo Waiting for MySQL...
    timeout /t 6 /nobreak >nul
)

echo Preparing database ^(first run only; existing data is kept^)...
"%XAMPP%\php\php.exe" setup.php
if errorlevel 1 (
    echo.
    echo Setup could not finish. Make sure MySQL is started in the XAMPP Control Panel,
    echo then double-click run.bat again.
    pause
    exit /b 1
)

echo.
echo VaxiCare is starting at http://localhost:8080
echo Parent website : http://localhost:8080/website-2/
echo Hospital/Admin : http://localhost:8080/adminpanel/login.php
echo Demo password for every account: Demo1234!
echo Keep this window open while using the app. Press Ctrl+C to stop.
echo.
start "" http://localhost:8080/website-2/
"%XAMPP%\php\php.exe" -S localhost:8080 -t .
pause
