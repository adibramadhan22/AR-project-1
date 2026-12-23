@echo off
title AR Coffee Shop - Publikasi Online (Cloudflare Tunnel)
echo ===============================================================
echo   AR Coffee Shop - Publikasi Website ke Internet Publik
echo ===============================================================
echo.
echo Pastikan:
echo  1. MySQL di XAMPP Control Panel sudah di-Start.
echo  2. Server Laravel sedang berjalan di port 8000.
echo     (Jika belum, jendela server Laravel akan dibuka otomatis)
echo.

netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul
if %errorlevel% neq 0 (
    echo Menjalankan server Laravel di http://127.0.0.1:8000 ...
    start "AR Coffee - Laravel Server" cmd /k ""C:\xampp\php\php.exe" artisan serve --host=127.0.0.1 --port=8000"
    timeout /t 3 /nobreak >nul
)

echo Membuka link publik HTTPS melalui Cloudflare Tunnel...
echo Salin link https://xxxx.trycloudflare.com yang muncul di kotak bawah!
echo ===============================================================
"C:\Program Files (x86)\cloudflared\cloudflared.exe" tunnel --url http://127.0.0.1:8000
pause
