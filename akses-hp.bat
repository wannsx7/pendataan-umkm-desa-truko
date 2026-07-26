@echo off
chcp 65001 >nul
cd /d "%~dp0"

echo ============================================
echo   Pendataan UMKM - Akses dari HP
echo ============================================
echo.

:: Minta admin untuk buka firewall port 8000
net session >nul 2>&1
if %errorLevel% neq 0 (
  echo Membuka jendela Administrator untuk izinkan port 8000...
  echo Klik "Ya" pada jendela User Account Control.
  powershell -Command "Start-Process -FilePath '%~f0' -Verb RunAs"
  exit /b
)

echo [1/4] Mengizinkan port 8000 di Firewall...
netsh advfirewall firewall delete rule name="Pendataan UMKM 8000" >nul 2>&1
netsh advfirewall firewall add rule name="Pendataan UMKM 8000" dir=in action=allow protocol=TCP localport=8000
if %errorLevel% equ 0 (
  echo      OK - Firewall sudah dibuka
) else (
  echo      GAGAL membuka firewall
)

echo [2/4] Mencari IP Wi-Fi laptop...
set IP=
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /R /C:"IPv4.*"') do (
  for /f "tokens=*" %%b in ("%%a") do (
    echo %%b | findstr /R "^192\.168\." >nul && set IP=%%b
    echo %%b | findstr /R "^10\." >nul && if not defined IP set IP=%%b
  )
)
set IP=%IP: =%
if not defined IP (
  echo      Tidak menemukan IP lokal. Pastikan Wi-Fi laptop menyala.
  pause
  exit /b 1
)
echo      IP terdeteksi: %IP%

echo [3/4] Update APP_URL di .env...
powershell -NoProfile -Command "$p=Get-Content -Raw '.env'; $p=$p -replace 'APP_URL=.*','APP_URL=http://%IP%:8000'; [IO.File]::WriteAllText((Resolve-Path '.env'), $p)"
echo      APP_URL=http://%IP%:8000

echo [4/4] Menjalankan server...
echo.
echo ============================================
echo  JANGAN buka http://0.0.0.0:8000
echo  Itu bukan alamat HP / browser!
echo.
echo  Buka di HP / laptop:
echo.
echo     http://%IP%:8000
echo.
echo  Syarat HP:
echo  - Wi-Fi SAMA dengan laptop
echo  - Data seluler dimatikan
echo ============================================
echo.
echo Jangan tutup jendela ini selama dipakai.
echo.

php artisan config:clear >nul
php artisan serve --host=0.0.0.0 --port=8000
pause
