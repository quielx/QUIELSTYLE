@echo off
setlocal
cd /d "%~dp0"

where php >nul 2>nul
if errorlevel 1 (
    echo PHP nao foi encontrado no PATH.
    echo Instale o PHP 8.x e tente novamente.
    pause
    exit /b 1
)

php -r "exit(extension_loaded('pdo_sqlite') ? 0 : 1);" >nul 2>nul
if errorlevel 1 (
    echo O PHP nao esta com o suporte SQLite habilitado.
    echo Habilite pdo_sqlite e sqlite3 no php.ini.
    pause
    exit /b 1
)

start "" http://127.0.0.1:8080/
php -S 127.0.0.1:8080 -t "%~dp0"
