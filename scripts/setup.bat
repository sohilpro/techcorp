@echo off
setlocal EnableExtensions
cd /d "%~dp0.."

if not exist ".env" (
	copy ".env.example" ".env" >nul
	echo [info] .env created from .env.example
)

for /f "usebackq eol=# tokens=1,* delims==" %%a in (".env") do set "%%a=%%b"
if not defined WP_PORT set "WP_PORT=8080"
if not defined WP_ADMIN_USER set "WP_ADMIN_USER=admin"
if not defined WP_ADMIN_PASSWORD set "WP_ADMIN_PASSWORD=admin12345"
if not defined WP_ADMIN_EMAIL set "WP_ADMIN_EMAIL=admin@example.com"

echo [1/5] Starting containers...
docker compose up -d --wait
if errorlevel 1 goto :fail

echo [2/5] Waiting for WordPress files...
set /a tries=0
:wait
docker compose run --rm -T wpcli config path >nul 2>&1
if not errorlevel 1 goto :ready
set /a tries+=1
if %tries% geq 40 goto :fail
timeout /t 3 /nobreak >nul
goto :wait

:ready
echo [3/5] Installing WordPress...
docker compose run --rm -T wpcli core is-installed >nul 2>&1
if errorlevel 1 (
	docker compose run --rm -T wpcli core install --url=http://localhost:%WP_PORT% --title=NexaTech --admin_user=%WP_ADMIN_USER% --admin_password=%WP_ADMIN_PASSWORD% --admin_email=%WP_ADMIN_EMAIL% --skip-email
	if errorlevel 1 goto :fail
)

echo [4/5] Language, timezone, plugins and theme...
docker compose run --rm -T wpcli language core install fa_IR --activate
docker compose run --rm -T wpcli option update timezone_string Asia/Tehran
docker compose run --rm -T wpcli plugin install advanced-custom-fields --activate
docker compose run --rm -T wpcli theme activate techcorp
docker compose run --rm -T wpcli post delete 1 2 --force >nul 2>&1

echo [5/5] Seeding demo content...
docker compose run --rm -T wpcli eval-file /tools/seed.php
docker compose run --rm -T wpcli eval-file /tools/seed-case-studies.php
if errorlevel 1 goto :fail

echo.
echo   Done.
echo   Site:    http://localhost:%WP_PORT%
echo   Admin:   http://localhost:%WP_PORT%/wp-admin
echo   Login:   %WP_ADMIN_USER% / %WP_ADMIN_PASSWORD%
exit /b 0

:fail
echo.
echo [error] Setup failed. See: docker compose logs --tail 50 wordpress
exit /b 1