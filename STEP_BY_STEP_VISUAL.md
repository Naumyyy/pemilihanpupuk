# 📸 Visual Step-by-Step Setup Guide

Panduan dengan penjelasan visual untuk setiap langkah.

---

## 🎯 Langkah 1: Buka PowerShell dan Cek IP Address

### Step 1.1: Buka PowerShell
```
1. Klik tombol Start Windows
2. Ketik: PowerShell
3. Klik: Windows PowerShell
   (atau: Windows Terminal jika tersedia)
```

**Tampilan:**
```
Windows PowerShell
Copyright (C) Microsoft Corporation. All rights reserved.

PS C:\Users\YourName\>
```

### Step 1.2: Navigate ke Project Folder
```powershell
cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI
```

**Output:**
```
PS C:\xampp\htdocs\SPK_PUPUK_KEDELAI>
```

### Step 1.3: Cek IP Address
```powershell
ipconfig | Select-String "IPv4 Address"
```

**Contoh Output:**
```
IPv4 Address. . . . . . . . . . . : 192.168.100.15
```

**Catat IP Anda!** (Dalam contoh: `192.168.100.15`)

---

## 🎯 Langkah 2: Jalankan Laravel Server

### Step 2.1: Pastikan Dependencies Sudah Install
```bash
composer install
npm install
```

### Step 2.2: Generate App Key
```bash
php artisan key:generate
```

### Step 2.3: Jalankan Server
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

**Tampilan Sukses:**
```
   INFO  Server running on [http://0.0.0.0:8000]

  Press Ctrl+C to shutdown the server
```

**Jangan tutup PowerShell ini!** (Server akan berhenti jika PowerShell ditutup)

---

## 🎯 Langkah 3: Test dari Laptop Sendiri

### Step 3.1: Buka Browser Laptop
1. Buka Chrome, Firefox, Edge, dll
2. Ketik di address bar:
   ```
   http://localhost:8000
   ```
   atau
   ```
   http://192.168.100.15:8000
   (ganti 192.168.100.15 dengan IP Anda)
   ```

### Step 3.2: Verifikasi
- ✅ Jika aplikasi tampil → Server berjalan dengan baik
- ❌ Jika error → Lihat error message

**Output Sukses:**
```
Aplikasi Laravel Anda tampil di browser laptop
```

---

## 🎯 Langkah 4: Akses dari HP di WiFi yang Sama

### Step 4.1: Pastikan HP Terhubung ke WiFi
```
1. Buka WiFi settings di HP
2. Cari SSID WiFi (nama WiFi laptop)
3. Connect ke WiFi yang SAMA
4. Masukkan password jika diminta
```

**Verifikasi:**
- HP menunjukkan: "Connected" dengan nama WiFi
- Status bar menunjukkan WiFi symbol

### Step 4.2: Buka Browser HP
```
1. Buka browser di HP (Chrome, Firefox, Opera, dll)
2. Ketik di address bar:
   http://192.168.100.15:8000
   (ganti 192.168.100.15 dengan IP Anda dari Step 1.3)
```

### Step 4.3: Verifikasi
- ✅ Jika aplikasi tampil di HP → **SUKSES! 🎉**
- ❌ Jika tidak muncul → Lanjutkan ke troubleshooting

---

## 🚨 Troubleshooting: Jika HP Tidak Bisa Akses

### Issue 1: "Connection Refused"

```
Penyebab: Firewall Windows memblokir port 8000

Solusi A: Allow via GUI (Mudah)
─────────────────────────────
1. Buka Windows Defender Firewall
   - Klik Start → Firewall
   
2. Click "Allow an app through firewall"
   
3. Click "Change settings"
   
4. Click "Allow another app"
   
5. Browse ke: C:\xampp\php\php.exe
   
6. Centang "Public"
   
7. Click OK

Solusi B: Allow via PowerShell (Cepat)
────────────────────────────────────
Buka PowerShell sebagai Administrator, ketik:
  New-NetFirewallRule -DisplayName "Laravel Port 8000" `
    -Direction Inbound `
    -Action Allow `
    -Protocol TCP `
    -LocalPort 8000 `
    -Profile Public,Private
```

### Issue 2: "WiFi Beda"

```
Penyebab: HP dan Laptop tidak terhubung ke WiFi yang sama

Solusi:
1. Di Laptop, lihat SSID WiFi yang aktif
   - Tanda WiFi di taskbar
   - Atau: ipconfig /all
   - Cari: "Description: Wireless LAN adapter"
   
2. Di HP, connect ke SSID yang SAMA
   - WiFi Settings
   - Pilih SSID yang sama
   - Input password
   - Wait "Connected"
```

### Issue 3: "IP Address Salah"

```
Penyebab: Menggunakan IP yang tidak sesuai

Verifikasi:
1. Di Laptop, jalankan: ipconfig
2. Cari bagian: "Wireless LAN adapter WiFi"
3. Catat: IPv4 Address (contoh: 192.168.100.15)
4. Di HP, akses: http://[IP-YANG-BENAR]:8000

Catatan:
- IPv4 Address = IP yang bisa diakses dari HP ✅
- Default Gateway = Router IP (bukan untuk akses app)
- Jangan gunakan localhost atau 127.0.0.1 ❌
```

### Issue 4: "Port 8000 Sudah Terpakai"

```
Penyebab: Aplikasi lain sudah menggunakan port 8000

Solusi:
1. Jalankan dengan port berbeda:
   php artisan serve --host=0.0.0.0 --port=3000
   
2. Akses dari HP dengan port baru:
   http://192.168.100.15:3000

Port alternatif yang biasa: 3000, 5000, 8080, 9000
```

---

## 🤖 Langkah Bonus: Menggunakan Script Otomatis

### Setup Script (Recommended)

**File: `run-server.ps1`** (PowerShell Script)

```powershell
# Cara menjalankan:
1. Buka PowerShell di project folder
2. Ketik: .\run-server.ps1
3. Tunggu output
```

**Script akan:**
- ✅ Cek IP Address otomatis
- ✅ Tampilkan URL akses
- ✅ Cek firewall status
- ✅ Jalankan server
- ✅ Tampilkan instruksi

**Contoh Output:**
```
╔════════════════════════════════════════════════════════╗
║   Laravel Server - Akses dari Jaringan WiFi Local     ║
╚════════════════════════════════════════════════════════╝

📡 INFORMASI JARINGAN ANDA:
─────────────────────────────────────────────────────────
  1. Interface: WiFi
     IP Address: 192.168.100.15

✅ IP yang akan digunakan: 192.168.100.15

📱 URL UNTUK AKSES:
─────────────────────────────────────────────────────────
  Dari Laptop: http://localhost:8000
  Dari HP:     http://192.168.100.15:8000
```

**File: `run-server.bat`** (Command Prompt Script)

```bash
# Cara menjalankan:
1. Double-click: run-server.bat
2. Atau buka CMD dan ketik: run-server.bat
```

---

## 📋 Complete Checklist

Gunakan checklist ini untuk ensure semua OK:

```
SETUP PHASE:
☐ cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI
☐ composer install (jika belum)
☐ npm install (jika belum)
☐ php artisan key:generate
☐ Database migration sudah berjalan

SERVER START:
☐ php artisan serve --host=0.0.0.0 --port=8000
☐ Output: "Server running on http://[0.0.0.0]:8000"
☐ PowerShell jangan ditutup (server berjalan)

NETWORK SETUP:
☐ IP Address Laptop sudah dicatat (ipconfig)
☐ HP terhubung ke WiFi yang SAMA
☐ Cek SSID WiFi sama-sama

FIREWALL SETUP:
☐ Port 8000 sudah di-allow di Windows Defender
☐ Atau run firewall rule dengan PowerShell

TEST DARI LAPTOP:
☐ Browser: http://localhost:8000 → ✅ OK

TEST DARI HP:
☐ Browser HP: http://192.168.x.x:8000 → ✅ OK
☐ Aplikasi tampil → SUKSES! 🎉

FINAL CHECK:
☐ Aplikasi berjalan normal
☐ Database terhubung
☐ Tidak ada error di logs
```

---

## 💡 Practical Tips

### Tip 1: Cepat Cek Status Server

Buat shortcut:
```powershell
# Simpan sebagai: check-status.ps1
$port = 8000
$process = Get-NetTCPConnection -LocalPort $port -ErrorAction SilentlyContinue
if ($process) {
    Write-Host "✅ Server running on port $port"
} else {
    Write-Host "❌ Server NOT running on port $port"
}
```

### Tip 2: Monitor Real-time Logs

```powershell
# Di terminal baru
Get-Content storage\logs\laravel.log -Tail 20 -Wait
```

### Tip 3: Share URL via QR Code

1. Buka https://qr-code-generator.com/
2. Input: `http://192.168.100.15:8000`
3. Generate QR
4. Share QR code ke orang lain
5. Mereka scan dengan HP → langsung buka aplikasi

### Tip 4: Keep Server Running

Jangan tutup PowerShell saat server running. Jika butuh terminal lain:
- Klik "+" di Windows Terminal
- Atau buka PowerShell baru

---

## 🔄 Complete Workflow Diagram

```
START
  │
  ├─► Open PowerShell
  │   cd project folder
  │
  ├─► Get IP: ipconfig
  │   (catat: 192.168.x.x)
  │
  ├─► Run: php artisan serve --host=0.0.0.0 --port=8000
  │   (tunggu: "Server running")
  │
  ├─► Test dari Laptop: http://localhost:8000
  │   ✅ Aplikasi tampil? YES → lanjutkan
  │   ❌ Error? NO → debug di laptop dulu
  │
  ├─► Connect HP ke WiFi SAMA
  │
  ├─► Test dari HP: http://192.168.x.x:8000
  │   ✅ Aplikasi tampil? YES → SUKSES! 🎉
  │   ❌ Connection refused? NO → Allow firewall
  │
  ├─► Allow Firewall (jika perlu)
  │   - Via GUI atau PowerShell
  │
  ├─► Test dari HP lagi: http://192.168.x.x:8000
  │   ✅ Aplikasi tampil? YES → SUKSES! 🎉
  │
  └─► Development dimulai!
```

---

## 🎓 Penjelasan Konsep

### Mengapa localhost tidak bisa dari HP?

```
localhost = 127.0.0.1 (loopback address)
  ↓
Hanya bisa diakses dari komputer ITU SENDIRI
  ↓
HP tidak bisa akses

SOLUSI:
Gunakan IP Address (192.168.x.x)
  ↓
Bisa diakses dari perangkat lain di network
  ↓
HP bisa akses!
```

### Mengapa perlu host=0.0.0.0?

```
localhost/127.0.0.1 = Hanya listen di loopback
  ↓
Incoming request dari network ditolak

0.0.0.0 = Listen di SEMUA interface
  ↓
Incoming request dari network diterima ✅
  ↓
HP bisa akses
```

### Mengapa perlu allow firewall?

```
Windows Defender Firewall
  ↓
Default blokir akses incoming ke port tertentu
  ↓
Allow port 8000
  ↓
Firewall izinkan akses ke port tersebut
  ↓
HP bisa koneksi ke aplikasi
```

---

## 🆘 Jika Masih Ada Masalah

1. **Baca file:** `TROUBLESHOOTING_DECISION_TREE.md`
2. **Cek:** `PANDUAN_FIREWALL.md` (jika firewall issue)
3. **Referensi:** `SKENARIO_AKSES_LENGKAP.md` (berbagai skenario)

---

✅ **Sekarang Anda siap setup Laravel dengan akses dari HP! Happy coding! 🚀**
