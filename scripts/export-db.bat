@echo off
setlocal
cd /d "%~dp0.."
if not exist dist mkdir dist

docker compose exec -T db sh -c "mariadb-dump -uroot -p$MARIADB_ROOT_PASSWORD --default-character-set=utf8mb4 --single-transaction --result-file=/tmp/techcorp.sql $MARIADB_DATABASE"
if errorlevel 1 goto :fail
docker compose cp db:/tmp/techcorp.sql dist\techcorp.sql
if errorlevel 1 goto :fail

echo [ok] dist\techcorp.sql
exit /b 0

:fail
echo [error] Database export failed. Are the containers running?
exit /b 1