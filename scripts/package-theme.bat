@echo off
setlocal
cd /d "%~dp0.."
if not exist dist mkdir dist
if exist dist\techcorp-theme.zip del /q dist\techcorp-theme.zip

tar -a -c -f dist\techcorp-theme.zip -C themes techcorp
if errorlevel 1 (
	echo [error] Packaging failed.
	exit /b 1
)

echo [ok] dist\techcorp-theme.zip
exit /b 0