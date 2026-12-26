@echo off
cd /d "%~dp0"
set "LOCAL_HTTP=1"
set "APP_MODE=demo"
echo http://127.0.0.1:8080/?lang=ru
php -S 127.0.0.1:8080 -t public
pause
