@echo off
REM Local development server. Double-click, then open http://localhost:8000
cd /d "%~dp0"
echo SMR Agro Nutrients - local development
echo http://localhost:8000
echo Press Ctrl+C to stop.
".tools\php\php.exe" -S localhost:8000 -t public_html public_html\router.php
