@echo off
setlocal
cd /d "%~dp0.."

echo This will DELETE the database and all uploaded files.
set /p confirm=Type YES to continue: 
if /i not "%confirm%"=="YES" (
	echo Cancelled.
	exit /b 1
)

docker compose down -v
echo [ok] Environment removed. Run scripts\setup.bat to start again.
exit /b 0