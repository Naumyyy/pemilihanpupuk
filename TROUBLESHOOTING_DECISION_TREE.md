# 🔧 Troubleshooting Decision Tree

Gunakan flow chart ini untuk menemukan solusi masalah Anda!

---

## 🎯 START: Apakah HP Bisa Akses Aplikasi?

```
┌─────────────────────────────────────────┐
│ HP bisa akses http://192.168.x.x:8000?  │
└────────────────┬────────────────────────┘
                 │
        ┌────────┴────────┐
        │                 │
       YES               NO
        │                 │
        └─────────────────┘
              │
              ▼
     ✅ SELESAI - SUKSES!
```

Jika **YES** → Berarti setup sudah benar! 🎉

Jika **NO** → Lanjutkan ke checklist di bawah.

---

## 📋 Checklist Umum (Coba Dulu)

```
1. [ ] Cek IP Address:
   ipconfig | Select-String "IPv4 Address"
   
2. [ ] Cek apakah Server Jalan:
   Lihat PowerShell, ada text "Laravel development server started"?
   
3. [ ] HP dan Laptop WiFi yang SAMA?
   Pastikan SSID WiFi identik
   
4. [ ] URL sudah benar?
   http://[IP-DARI-IPCONFIG]:8000
   (Ganti [IP-DARI-IPCONFIG] dengan IP yang dicatat)
```

Jika semua sudah cek dan masih tidak bisa, lanjutkan ke bagian berikut sesuai gejala.

---

## 🌳 DECISION TREE LENGKAP

### PROBLEM 1: "Connection Refused" atau "Unable to Connect"

```
┌─────────────────────────────────────┐
│ Error: Connection refused / timeout │
└──────────────┬──────────────────────┘
               │
        ┌──────▼──────┐
        │ Server berjalan? │
        └──────┬──────┘
           YES │ NO
               │  │
               │  ▼
               │  ❌ Server tidak berjalan
               │  Solusi:
               │  1. Buka PowerShell
               │  2. cd c:\xampp\htdocs\SPK_PUPUK_KEDELAI
               │  3. php artisan serve --host=0.0.0.0 --port=8000
               │  4. Tunggu "server started"
               │
               ▼
        ┌──────────────┐
        │ WiFi sama?   │
        └──────┬───────┘
           YES │ NO
               │  │
               │  ▼
               │  ❌ WiFi BEDA
               │  Solusi:
               │  1. Disconnect HP dari WiFi
               │  2. Connect HP ke WiFi yang sama
               │  3. Cek SSID (nama WiFi) sudah sama
               │
               ▼
        ┌──────────────┐
        │ IP benar?    │
        └──────┬───────┘
           YES │ NO
               │  │
               │  ▼
               │  ❌ IP SALAH
               │  Solusi:
               │  1. Jalankan: ipconfig
               │  2. Cari "IPv4 Address"
               │  3. Catat IP yang benar
               │  4. URL di HP: http://[IP-BENAR]:8000
               │
               ▼
        ┌──────────────┐
        │ Firewall?    │
        └──────┬───────┘
           YES │ NO
               │  │
               │  ▼
               │  ✅ Jika semua di atas OK, coba:
               │  1. Disable firewall temporary (test saja)
               │  2. Jika bisa akses → benar firewall masalah
               │  3. Baca: PANDUAN_FIREWALL.md untuk solusi
               │
               ▼
           ✅ WINDOWS DEFENDER
              MEMBLOKIR
           Solusi:
           Baca: PANDUAN_FIREWALL.md
           → Allow Port 8000
```

---

### PROBLEM 2: Port 8000 Sudah Terpakai

```
┌────────────────────────────────────┐
│ Error: Port 8000 already in use    │
└──────────────┬─────────────────────┘
               │
               ▼
        ┌──────────────────┐
        │ Gunakan Port Lain│
        └──────────────────┘
               │
        ┌──────▼──────────┐
        │ Jalankan:       │
        │ php artisan     │
        │ serve           │
        │ --host=0.0.0.0  │
        │ --port=3000     │
        │ (ganti 3000)    │
        └────────┬────────┘
                 │
                 ▼
        ┌──────────────────┐
        │ URL di HP:       │
        │ http://IP:3000   │
        └──────────────────┘
                 │
                 ▼
                 ✅ OK
```

**Contoh port alternatif:** `3000`, `5000`, `8080`, `9000`

---

### PROBLEM 3: WiFi Campus/Kantor Blokir Port

```
┌─────────────────────────────────────┐
│ WiFi blokir port 8000 (atau lain)   │
└──────────────┬──────────────────────┘
               │
        ┌──────▼──────────┐
        │ Solusi A: Port  │
        │ Alternatif      │
        │ (80, 443, 8888) │
        └────────┬────────┘
                 │
                 ▼
        Hubungi WiFi Admin:
        "Bisa buka port 8000 untuk dev?"
        Atau coba: 80, 443, 8888
                 │
        ┌────────▼────────┐
        │ Jika berhasil ✅ │
        │ Jika tidak ❌    │
        └────────┬────────┘
                 │
        Solusi B: VPN
        - Hubungkan ke VPN kantor
        - Lalu jalankan server
                 │
                 ▼
                 ✅ Port bypass via VPN
```

---

### PROBLEM 4: "ERR_NAME_NOT_RESOLVED" atau "Unreachable"

```
┌────────────────────────────────┐
│ DNS/Network Error              │
└────────────────┬───────────────┘
               │
        ┌──────▼──────┐
        │ Ping Test   │
        │ dari HP     │
        │ ping 192... │
        └──────┬──────┘
           OK  │  FAIL
               │   │
               │   ▼
               │   ❌ NETWORK DISCONNECTED
               │   Solusi:
               │   1. Reconnect WiFi
               │   2. Restart WiFi Router
               │   3. Cek signal HP
               │
               ▼
        ✅ Ping OK
           Berarti network OK
           Problem: Port/Firewall
           Baca: PROBLEM 1 atau 3
```

---

### PROBLEM 5: "Bad Gateway" atau "Blank Page"

```
┌────────────────────────────────┐
│ Server respond tapi page blank  │
└────────────────┬───────────────┘
               │
        ┌──────▼──────────────┐
        │ Check Server Logs   │
        │ storage/logs/       │
        │ laravel.log         │
        └──────┬──────────────┘
               │
        ┌──────▼──────────────┐
        │ Ada Error?          │
        └──────┬──────────────┘
           YES │ NO
               │  │
               │  ▼
               │  - PHP error
               │  - Database error
               │  - Permission error
               │  Fix sesuai error
               │
               ▼
        ✅ Baca error message
           dan fix bug-nya
```

---

### PROBLEM 6: "Database Connection Error"

```
┌────────────────────────────────┐
│ Error: Can't connect to MySQL   │
└────────────────┬───────────────┘
               │
        ┌──────▼──────────────┐
        │ MySQL Berjalan?     │
        │ (di XAMPP)          │
        └──────┬──────────────┘
           YES │ NO
               │  │
               │  ▼
               │  Buka XAMPP Control Panel
               │  Klik "Start" untuk MySQL
               │
               ▼
        ┌──────────────────┐
        │ .env benar?      │
        │ - DB_HOST        │
        │ - DB_DATABASE    │
        │ - DB_USERNAME    │
        │ - DB_PASSWORD    │
        └──────┬───────────┘
           YES │ NO
               │  │
               │  ▼
               │  Edit .env dengan
               │  setting MySQL yang benar
               │
               ▼
        ✅ Database OK
```

---

### PROBLEM 7: "Access Denied" atau "503 Service Unavailable"

```
┌──────────────────────────────┐
│ Server error (5xx)           │
└──────────────┬───────────────┘
               │
        ┌──────▼──────────────┐
        │ Check PHP Error Log │
        │ storage/logs/       │
        │ laravel.log         │
        └──────┬──────────────┘
               │
        Solusi:
        1. Baca error message
        2. Google error tersebut
        3. Fix bug di code
        4. Restart server
               │
               ▼
               ✅ OK
```

---

### PROBLEM 8: "You are not allowed to access this resource"

```
┌───────────────────────────┐
│ Forbidden / Permission    │
│ Error (403)               │
└───────────────┬───────────┘
               │
        ┌──────▼──────────────┐
        │ Middleware/Auth?    │
        │ Login diperlukan?   │
        └──────┬──────────────┘
           YES │ NO
               │  │
               │  ▼
               │  - File permission error
               │  - storage/ folder writable?
               │  - Check file permissions
               │
               ▼
        Cek authentication:
        - Apakah sudah login?
        - Token valid?
        - Authorization header?
               │
               ▼
               ✅ Login/Fix Auth
```

---

## 📊 Matrix Debugging

Gunakan tabel ini untuk mapping gejala ke penyebab:

| Error Message | Paling Mungkin | Cek Dulu |
|--------------|--------------|----------|
| Connection refused | Port/Firewall | Server running? Port 8000 open? |
| Connection timeout | WiFi/Network | WiFi sama? Ping test? |
| ERR_NAME_NOT_RESOLVED | Network | Ping ke IP? Internet OK? |
| Blank page | PHP error | storage/logs/laravel.log? |
| 500 error | Server error | Laravel.log? Database? |
| 503 error | Service down | Server berjalan? |
| 403 Forbidden | Permission | File permission? Auth? |
| Database error | MySQL down | MySQL running di XAMPP? |
| Port in use | Other app | netstat -ano \| findstr :8000 |

---

## 🛠️ Command Debugging

### Cek Server Status
```bash
# Lihat di PowerShell output Laravel serve
# Ada text "Laravel development server started"?
```

### Cek Port
```powershell
netstat -ano | findstr :8000
```
Output:
- Ada → port listening ✅
- Kosong → port tidak ada/error

### Cek Process
```powershell
Get-Process | findstr php
```
Output:
- Ada → PHP running ✅
- Kosong → PHP not running

### Cek Error Log
```bash
# Buka file:
storage/logs/laravel.log

# Atau tail (PowerShell):
Get-Content storage\logs\laravel.log -Tail 50 -Wait
```

### Test Connection dari HP (Termux/Terminal)
```bash
# Di HP (perlu Termux app)
curl -v http://192.168.x.x:8000
```

---

## 🔍 Advanced Debugging

### Verbose Mode
```bash
# Jalankan server dengan verbose
php artisan serve --host=0.0.0.0 --port=8000 --verbose
```

### Debug Query
```php
// Di Laravel code
DB::connection()->enableQueryLog();
// ... query
dd(DB::getQueryLog());
```

### Check Response Headers
```bash
# Cek HTTP headers dari browser:
# Buka DevTools (F12)
# → Network tab
# → Lihat request/response headers
```

---

## 📞 Jika Masih Tidak Ketemu Solusi

Kumpulkan data ini dan cari di Google atau StackOverflow:

1. **Error message lengkap** (copy-paste exact text)
2. **Output dari:** `ipconfig`
3. **Output dari:** `php artisan serve ...`
4. **Content dari:** `storage/logs/laravel.log`
5. **Browser error** (F12 → Console tab)
6. **PHP version:** `php -v`
7. **Laravel version:** `php artisan -v`

---

## ✅ Verification Checklist

Setelah fix masalah, verifikasi dengan:

```
☐ Server berjalan: php artisan serve --host=0.0.0.0 --port=8000
☐ Laptop bisa akses: http://localhost:8000 ✅
☐ HP bisa akses: http://192.168.x.x:8000 ✅
☐ Database terhubung: ✅
☐ Aplikasi berjalan normal: ✅
☐ Tidak ada error di laravel.log: ✅
```

---

✅ **Selesai! Debugging seharusnya berhasil dengan panduan ini.** 🎉

Jika masih ada masalah, hubungi support atau cari di Stack Overflow dengan error message yang spesifik.
