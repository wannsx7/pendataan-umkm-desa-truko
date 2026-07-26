@echo off
echo ========================================
echo Setup Jaringan untuk Akses HP
echo ========================================
echo.

echo Mendapatkan IP lokal komputer...
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    for /f "tokens=* delims= " %%b in ("%%a") do set LOCAL_IP=%%b
)

echo IP Lokal: %LOCAL_IP%
echo.

echo Mengubah APP_URL di .env...
if exist .env (
    findstr /v "APP_URL=" .env > .env.tmp
    echo APP_URL=http://%LOCAL_IP%:8000 >> .env.tmp
    move /y .env.tmp .env >nul
    echo APP_URL sudah diubah ke: http://%LOCAL_IP%:8000
) else (
    echo File .env tidak ditemukan!
    pause
    exit /b 1
)

echo.
echo ========================================
echo Setup selesai!
echo ========================================
echo.
echo Sekarang jalankan server dengan perintah:
echo php artisan serve --host=0.0.0.0 --port=8000
echo.
echo Pastikan HP dan komputer terhubung ke jaringan WiFi yang sama.
echo.
pause
