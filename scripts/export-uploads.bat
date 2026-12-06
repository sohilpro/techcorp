@echo off
setlocal
cd /d "%~dp0.."
if not exist dist mkdir dist
if exist dist\uploads rmdir /s /q dist\uploads

docker compose cp wordpress:/var/www/html/wp-content/uploads dist\uploads
if errorlevel 1 goto :fail
tar -a -c -f dist\uploads.zip -C dist uploads
if errorlevel 1 goto :fail
rmdir /s /q dist\uploads

echo [ok] dist\uploads.zip
exit /b 0

:fail
echo [error] Uploads export failed.
exit /b 1