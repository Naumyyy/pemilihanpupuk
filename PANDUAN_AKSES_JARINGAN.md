# 📱 Panduan Lengkap: Akses Laravel dari HP di Jaringan WiFi

## 🎯 Tujuan
Menjalankan aplikasi Laravel sehingga bisa diakses dari HP Android atau perangkat lain di jaringan WiFi yang sama.

---

## 🔧 LANGKAH 1: Cek File Konfigurasi Laravel

### A. Buka file `.env`
```
File: c:\xampp\htdocs\SPK_PUPUK_KEDELAI\.env
```

Pastikan memiliki setting seperti ini:
```env
APP_NAME="SPK Pupuk Kedelai"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### B. Jika belum ada file `.env`
Salin dari `.env.example`:
```bash
cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI
copy .env.example .env
php artisan key:generate
```

---

## 🌐 LANGKAH 2: Cara Mendapatkan IP Address Lokal (IPv4) Windows

### Metode 1: Command Prompt
```bash
# Buka Command Prompt / PowerShell
# Ketik perintah:
ipconfig
```

**Cari bagian:** `Wireless LAN adapter WiFi` atau `Ethernet adapter`
```
IPv4 Address. . . . . . . . . . . : 192.168.x.x
Subnet Mask . . . . . . . . . . . : 255.255.255.0
```

✅ **Catat IP Address Anda** (misal: `192.168.100.15`)

### Metode 2: PowerShell (Lebih Mudah)
```powershell
# Tampilkan IP lokal secara otomatis
ipconfig | Select-String "IPv4 Address"
```

### Metode 3: Script Otomatis (Lihat Bagian Bawah)
Gunakan script `run-server.ps1` yang sudah kami siapkan.

---

## 🚀 LANGKAH 3: Menjalankan Server Laravel

### Metode A: Menggunakan Command Biasa
```bash
cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI

# Jalankan dengan host 0.0.0.0 (akses publik di jaringan)
php artisan serve --host=0.0.0.0 --port=8000
```

**Output akan terlihat seperti:**
```
Laravel development server started on http://[0.0.0.0]:8000
```

### Metode B: Menggunakan Script Otomatis (Recommended ✅)
Lihat bagian **LANGKAH 4** di bawah.

---

## ⚡ LANGKAH 4: Script Otomatis (PowerShell)

### Gunakan file `run-server.ps1`
File ini akan:
1. ✅ Menampilkan IP Address lokal Anda
2. ✅ Menjalankan Laravel serve dengan host `0.0.0.0`
3. ✅ Menampilkan URL yang bisa diakses dari HP
4. ✅ Menampilkan instruksi langkah selanjutnya

**Cara menjalankan:**
```powershell
# Buka PowerShell Administrator
# Arahkan ke folder project
cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI

# Jalankan script
.\run-server.ps1
```

Jika muncul error `cannot be loaded because running scripts is disabled`, jalankan:
```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
```

---

## 📱 LANGKAH 5: Akses dari HP Android

### A. Pastikan HP dalam WiFi yang Sama
- ✅ HP dan Laptop **terhubung ke WiFi yang sama**
- ❌ HP tidak boleh menggunakan hotspot dari HP lain

### B. Buka Browser di HP
Ketik URL:
```
http://192.168.x.x:8000
```

**Contoh:**
- Jika IP Anda: `192.168.100.15` → Akses: `http://192.168.100.15:8000`
- Jika IP Anda: `192.168.1.50` → Akses: `http://192.168.1.50:8000`

### C. Jika Masih Tidak Muncul
Lihat section **Troubleshooting** di bawah.

---

## ❌ Mengapa `localhost:8000` Tidak Bisa Diakses dari HP?

### Penjelasan Teknis:
| Istilah | Artinya | Bisa Diakses dari Mana |
|---------|--------|----------------------|
| **localhost** atau **127.0.0.1** | Komputer itu sendiri | ✅ Hanya dari komputer yang sama |
| **0.0.0.0** | Semua antarmuka jaringan | ✅ Dari komputer dan perangkat lain |
| **IP Address Lokal** (192.168.x.x) | Alamat unik di jaringan WiFi | ✅ Dari perangkat mana saja di WiFi |

### Analogi:
- `localhost` = Telepon di kantor (hanya orang di kantor bisa menelepon)
- `192.168.x.x` = Nomor HP (bisa dihubungi dari mana saja di jaringan)

---

## 🔥 Troubleshooting: Jika Koneksi Gagal

### ❌ Problem 1: HP Tidak Bisa Mengakses Aplikasi

**Solusi A: Cek Firewall Windows**
1. Buka `Windows Defender Firewall`
2. Klik `Allow an app through firewall`
3. Cari `PHP` atau `php.exe`
4. ✅ Centang **Public** (untuk jaringan publik/WiFi)
5. Klik **OK**

**Solusi B: Disable Firewall (Sementara, untuk Testing)**
```powershell
# (Jalankan PowerShell sebagai Administrator)

# Disable
netsh advfirewall set allprofiles state off

# Enable kembali
netsh advfirewall set allprofiles state on
```

⚠️ **PENTING:** Ini hanya untuk testing. Aktifkan kembali setelah selesai.

**Solusi C: Buka Port 8000 secara Permanen**
```powershell
# (Jalankan PowerShell sebagai Administrator)
New-NetFirewallRule -DisplayName "Laravel Port 8000" `
  -Direction Inbound `
  -Action Allow `
  -Protocol TCP `
  -LocalPort 8000
```

---

### ❌ Problem 2: WiFi Campus/Kantor Blokir Port 8000

Jika menggunakan WiFi kampus atau kantor yang ketat:

**Solusi A: Gunakan Port Berbeda**
```bash
php artisan serve --host=0.0.0.0 --port=3000
# Atau port: 5000, 8080, 9000
```

**Solusi B: Minta Admin Buka Port**
Hubungi IT Support untuk membuka port 8000 atau 3000.

**Solusi C: Gunakan VPN (Workaround)**
Jika WiFi memblokir banyak port, gunakan VPN alternatif.

---

### ❌ Problem 3: HP dan Laptop Tidak Terhubung ke WiFi yang Sama

**Solusi:**
1. Matikan dan hubungkan ulang ke WiFi
2. Pastikan password WiFi benar
3. Jika perlu, lakukan restart router WiFi

**Cek:**
```powershell
# Lihat jaringan WiFi yang terhubung
netsh wlan show interfaces
```

---

### ❌ Problem 4: Port 8000 Sudah Terpakai

**Cek port yang sedang digunakan:**
```powershell
netstat -ano | findstr :8000
```

**Solusi:**
- Gunakan port lain: `php artisan serve --host=0.0.0.0 --port=3000`
- Atau tutup aplikasi yang menggunakan port 8000

---

## 🛠️ Verifikasi Setup Anda

Gunakan checklist ini untuk memastikan semuanya benar:

```
☐ File .env sudah ada
☐ APP_DEBUG=true di .env
☐ Laravel serve berjalan dengan --host=0.0.0.0
☐ IP Address lokal sudah dicatat (misal: 192.168.100.15)
☐ HP terhubung ke WiFi yang sama
☐ Firewall Windows sudah allow port 8000
☐ Bisa akses dari browser HP dengan http://192.168.x.x:8000
```

---

## 📋 Contoh Kasus Nyata

### Skenario: Kantor dengan WiFi "Kantor-Guest"

1. **Laptop terhubung ke:** `Kantor-Guest` WiFi
2. **HP terhubung ke:** `Kantor-Guest` WiFi (WiFi yang SAMA)
3. **IP Address Laptop:** `192.168.10.50` (dari hasil `ipconfig`)
4. **Jalankan server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
5. **Akses dari HP:**
   ```
   http://192.168.10.50:8000
   ✅ Akan membuka aplikasi!
   ```

---

## 💡 Tips Tambahan

### A. Mempermudah Akses (QR Code)
Jika ingin berbagi URL ke orang lain:
1. Generate QR Code dari URL `http://192.168.x.x:8000`
2. Share QR Code tersebut
3. Orang lain tinggal scan dengan HP

**Tool:** Gunakan https://qr-code-generator.com/

### B. Menggunakan Hostname Ketika IP Berubah
Jika IP Address sering berubah, gunakan hostname:
1. Edit file hosts HP (jika root access): `/etc/hosts`
2. Tambahkan: `192.168.x.x  laravel-dev`
3. Akses: `http://laravel-dev:8000`

### C. Development Mode vs Production
**Saat Development (sekarang):**
```bash
APP_DEBUG=true
php artisan serve --host=0.0.0.0
```

**Saat Production (nanti):**
- Gunakan server profesional seperti nginx/Apache
- Set APP_DEBUG=false
- Gunakan HTTPS

---

## 📞 Jika Masih Ada Masalah

### Informasi yang Perlu Dikumpulkan:
1. Output dari `ipconfig` (IP Address Anda)
2. Error message saat akses dari HP
3. Hasil dari `php artisan serve --host=0.0.0.0 --port=8000`
4. Status firewall Windows

### Cara Debug:
```bash
# 1. Cek apakah port 8000 listening
netstat -ano | findstr :8000

# 2. Cek apakah server berjalan
# (Lihat output dari command di atas, harusnya ada)

# 3. Cek dari HP dengan ping
# (HP harus bisa ping ke 192.168.x.x)
```

---

## ✅ Kesimpulan

| Langkah | Command |
|---------|---------|
| 1. Cek IP | `ipconfig` atau gunakan `run-server.ps1` |
| 2. Jalankan Server | `php artisan serve --host=0.0.0.0 --port=8000` |
| 3. Akses dari HP | `http://192.168.x.x:8000` (ganti dengan IP Anda) |
| 4. Jika Gagal | Lihat section Troubleshooting |

**Selamat mencoba! 🎉**
