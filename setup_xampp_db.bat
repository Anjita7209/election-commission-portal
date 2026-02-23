@echo off
setlocal

set "SCRIPT_DIR=%~dp0"
set "SCHEMA_FILE=%SCRIPT_DIR%schema.sql"
set "MYSQL_EXE=D:\xampp\mysql\bin\mysql.exe"

if not exist "%SCHEMA_FILE%" (
    echo [ERROR] schema.sql not found at:
    echo %SCHEMA_FILE%
    exit /b 1
)

if not exist "%MYSQL_EXE%" (
    where mysql >nul 2>nul
    if errorlevel 1 (
        echo [ERROR] mysql client not found.
        echo Start XAMPP MySQL and ensure either:
        echo 1^) C:\xampp\mysql\bin\mysql.exe exists, or
        echo 2^) mysql is available in PATH.
        exit /b 1
    ) else (
        set "MYSQL_EXE=mysql"
    )
)

echo Running database setup using:
echo %MYSQL_EXE%
echo.

"%MYSQL_EXE%" -u root < "%SCHEMA_FILE%"
if errorlevel 1 (
    echo.
    echo [ERROR] Database setup failed.
    echo If your MySQL root user has a password, edit this file and use:
    echo "%MYSQL_EXE%" -u root -p ^< "%SCHEMA_FILE%"
    exit /b 1
)

echo.
echo [OK] Database setup complete.
echo Database: election_db
echo Table: news
exit /b 0
