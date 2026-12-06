@echo off
setlocal
cd /d "%~dp0.."

call scripts\package-theme.bat
if errorlevel 1 exit /b 1
call scripts\export-db.bat
if errorlevel 1 exit /b 1
call scripts\export-uploads.bat
if errorlevel 1 exit /b 1

echo.
echo [ok] Everything is in the dist folder.
exit /b 0