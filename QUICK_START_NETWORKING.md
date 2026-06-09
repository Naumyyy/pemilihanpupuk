# 🚀 QUICK START: Akses Laravel dari HP (Ringkas & Cepat)

## ⚡ Langkah Paling Singkat (3 Menit)

### 1️⃣ Cari IP Address Laptop Anda
Buka PowerShell dan ketik:
```powershell
ipconfig | Select-String "IPv4 Address"
```

**Catat IP Address** (contoh: `192.168.100.15`)

---

### 2️⃣ Jalankan Server Laravel
Buka Command Prompt atau PowerShell di folder project:
```bash
cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI

php artisan serve --host=0.0.0.0 --port=8000
```

---

### 3️⃣ Akses dari HP
Di browser HP, ketik:
```
http://192.168.100.15:8000
```
(ganti `192.168.100.15` dengan IP Anda dari step 1)

---

## ⚙️ Jika Tidak Bisa Diakses dari HP

### A. Cek WiFi
- ✅ HP dan Laptop harus terhubung ke **WiFi yang SAMA**
- ❌ Jangan pakai hotspot dari HP lain

### B. Allow Firewall (Windows)
```powershell
# PowerShell (Run as Administrator)
New-NetFirewallRule -DisplayName "Laravel Port 8000" `
  -Direction Inbound `
  -Action Allow `
  -Protocol TCP `
  -LocalPort 8000
```

Atau manual:
1. Buka `Windows Defender Firewall`
2. `Allow an app through firewall`
3. Cari `PHP` → centang `Public`
4. Klik OK

### C. WiFi Campus/Kantor Blokir?
Gunakan port lain:
```bash
php artisan serve --host=0.0.0.0 --port=3000
```
Akses: `http://192.168.x.x:3000`

---

## 💡 Mengapa Localhost Tidak Bisa?

```
localhost  = Hanya komputer sendiri
0.0.0.0    = Semua perangkat di jaringan ✅
192.168.x.x = Alamat unik di WiFi ✅
```

---

## 🤖 Menggunakan Script Otomatis (Recommended)

Gunakan script yang sudah disiapkan:

### PowerShell (Windows 10/11):
```powershell
cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI
.\run-server.ps1
```

### Command Prompt:
Double-click file `run-server.bat`

Script ini akan:
- ✅ Tampilkan IP otomatis
- ✅ Jalankan server
- ✅ Tampilkan URL akses
- ✅ Cek firewall status

---

## 📱 URL Akses

| Perangkat | URL |
|-----------|-----|
| Laptop sendiri | `http://localhost:8000` |
| HP (WiFi sama) | `http://192.168.x.x:8000` |
| PC lain (WiFi sama) | `http://192.168.x.x:8000` |

---

## ❌ Troubleshooting Cepat

| Problem | Solusi |
|---------|--------|
| HP tidak bisa akses | 1. Cek WiFi sama, 2. Allow firewall, 3. Cek IP address |
| Port 8000 sudah terpakai | Gunakan port lain: `--port=3000` |
| Firewall blokir | Allow port 8000 di Windows Defender |
| WiFi campus blokir port | Hubungi IT atau gunakan port 80/443 |
| "command not found: php" | Pastikan PHP sudah di PATH system |
| "Connection refused" | Cek apakah server masih jalan (lihat output PowerShell) |

---

## 📞 Referensi Lengkap
Untuk penjelasan lebih detail, baca: **PANDUAN_AKSES_JARINGAN.md**

---

✅ **Selesai! Sekarang HP Anda bisa akses aplikasi Laravel!**
