@echo off
REM Script Batch untuk Menjalankan Laravel Server
REM File: run-server.bat
REM Cara menjalankan: Double-click file ini atau ketik: run-server.bat

setlocal enabledelayedexpansion

cls

REM Set warna output (jika Windows 10+)
echo.
echo ====================================================================
echo   Laravel Server - Akses dari Jaringan WiFi Local
echo ====================================================================
echo.

REM Tampilkan IP Address
echo.
echo [*] INFORMASI JARINGAN ANDA:
echo ====================================================================
echo.

ipconfig | findstr /I "IPv4 Address"

echo.
echo [*] JALANKAN PERINTAH INI JIKA PERLU IP LENGKAP:
echo     ipconfig
echo.

REM Tampilkan informasi server
echo ====================================================================
echo [*] KONFIGURASI SERVER:
echo ====================================================================
echo     Host    : 0.0.0.0 (Akses publik di jaringan lokal)
echo     Port    : 8000
echo     Project : %CD%
echo.

REM Instruksi penting
echo ====================================================================
echo [*] INSTRUKSI PENTING:
echo ====================================================================
echo     1. Cek IP Address dari output di atas (cari "IPv4 Address")
echo        Contoh: 192.168.100.15
echo.
echo     2. Dari HP: Buka browser dan akses
echo        http://[IP-ADDRESS]:8000
echo.
echo     3. Pastikan HP terhubung ke WiFi yang SAMA
echo.
echo     4. Jika perlu membuka port di firewall:
echo        - Buka Windows Defender Firewall
echo        - Click "Allow an app through firewall"
echo        - Cari PHP dan centang "Public"
echo.
echo     5. Untuk hentikan server, tekan CTRL+C
echo.
echo ====================================================================
echo.

REM Jalankan server
cd /d c:\xampp\htdocs\SPK_PUPUK_KEDELAI
echo [+] Menjalankan Laravel serve...
echo.

php artisan serve --host=0.0.0.0 --port=8000

REM Tunggu jika ada error
pause
