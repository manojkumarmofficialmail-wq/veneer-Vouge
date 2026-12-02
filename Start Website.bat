@echo off
title Veneer ^& Vogue - Local Preview
cd /d "%~dp0"
echo.
echo   Veneer ^& Vogue website is running at:  http://localhost:8000
echo   Admin panel:                             http://localhost:8000/admin/
echo.
echo   Keep this window open while previewing. Close it to stop the site.
echo.
start "" "http://localhost:8000"
"%~dp0tools\php\php.exe" -c "%~dp0tools\php\php.ini" -S localhost:8000 -t "%~dp0website"
pause
