@echo off
setlocal
cd /d "%~dp0.."

set "VER=1.1.20"
set "DEST=themes\techcorp\assets\vendor"
if not exist "%DEST%" mkdir "%DEST%"

curl.exe -fL -o "%DEST%\lenis.min.js" "https://cdn.jsdelivr.net/npm/lenis@%VER%/dist/lenis.min.js"
if errorlevel 1 goto :fail

curl.exe -fsL -o "%DEST%\lenis.LICENSE.txt" "https://raw.githubusercontent.com/darkroomengineering/lenis/main/LICENSE"

for %%F in ("%DEST%\lenis.min.js") do echo [ok] lenis.min.js - %%~zF bytes
exit /b 0

:fail
echo [error] Download failed. Check your internet connection or change VER in this file.
exit /b 1