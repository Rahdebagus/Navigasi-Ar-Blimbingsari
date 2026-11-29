@echo off
REM Run this CodeIgniter 3 app like "php artisan serve".
REM Double-click this file, or run  serve  from this folder.
cd /d "%~dp0"
echo ============================================
echo   App berjalan di: http://127.0.0.1:8080/
echo   Tekan Ctrl+C untuk berhenti.
echo ============================================
"C:\xampp\php\php.exe" -S 127.0.0.1:8080 router.php
