# 📄 Cheat Sheet: Akses Laravel dari HP (One-Page)

## ⚡ 3 Langkah Paling Penting

### 1. Cek IP Laptop
```powershell
ipconfig | Select-String "IPv4 Address"
# Contoh output: 192.168.100.15
```

### 2. Jalankan Server
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 3. Akses dari HP
```
Browser HP → http://192.168.100.15:8000
(Ganti IP dengan hasil dari step 1)
```

---

## 📋 Quick Reference

| Hal | Command |
|-----|---------|
| **Cek IP** | `ipconfig` atau `.\run-server.ps1` |
| **Jalankan Server** | `php artisan serve --host=0.0.0.0 --port=8000` |
| **Port Berbeda** | `--port=3000` (jika 8000 sudah terpakai) |
| **Stop Server** | `CTRL+C` di PowerShell |
| **Allow Firewall** | Buka Windows Defender → Allow PHP di Public |

---

## ✅ Checklist Sebelum Akses

```
☐ File .env ada di project
☐ composer install sudah dijalankan
☐ npm install sudah dijalankan (jika ada package.json)
☐ php artisan key:generate sudah dijalankan
☐ HP dan Laptop terhubung WiFi SAMA
☐ Port 8000 sudah di-allow firewall
☐ Server Laravel masih berjalan (check PowerShell)
```

---

## ❌ Troubleshooting Cepat

| Problem | Solusi |
|---------|--------|
| HP tidak bisa akses | 1. Cek WiFi sama 2. Allow firewall 3. Cek IP address |
| Connection refused | Server belum jalan, jalankan: `php artisan serve ...` |
| Port sudah terpakai | Gunakan port lain: `--port=3000` |
| Firewall block | Allow di Windows Defender Firewall |
| "Connection timeout" | Cek apakah IP address benar, ping test |
| WiFi block port 8000 | Gunakan port 3000/5000/80/443 atau hubungi admin |

---

## 🔥 Allow Firewall (2 Cara)

### Cara A: GUI (Mudah)
1. Buka Windows Defender Firewall
2. Allow an app through firewall
3. Cari PHP → centang Public → OK

### Cara B: PowerShell (Cepat)
```powershell
# Run as Administrator
New-NetFirewallRule -DisplayName "Laravel Port 8000" `
  -Direction Inbound `
  -Action Allow `
  -Protocol TCP `
  -LocalPort 8000 `
  -Profile Public,Private
```

---

## 🤖 Gunakan Script Otomatis

```bash
# PowerShell
.\run-server.ps1

# Atau double-click
run-server.bat
```

Script akan:
- ✅ Cek IP otomatis
- ✅ Show URL akses
- ✅ Check firewall status
- ✅ Jalankan server

---

## 💡 Tips

- **URL untuk test:** `http://192.168.x.x:8000` (sesuaikan IP)
- **localhost** = Hanya komputer sendiri (❌ HP tidak bisa)
- **0.0.0.0** = Semua interface (✅ HP bisa)
- **Jika perlu share:** Generate QR code dari URL

---

## 📁 File-File Penting

| File | Isi |
|------|-----|
| `.env` | Konfigurasi app |
| `run-server.ps1` | Script otomatis (PowerShell) |
| `run-server.bat` | Script otomatis (Command Prompt) |
| `PANDUAN_AKSES_JARINGAN.md` | Penjelasan lengkap |
| `QUICK_START_NETWORKING.md` | Quick start |
| `PANDUAN_FIREWALL.md` | Firewall troubleshooting |
| `SKENARIO_AKSES_LENGKAP.md` | Berbagai skenario |

---

## 🔐 Keamanan

⚠️ **UNTUK DEVELOPMENT SAJA!**

- ❌ Jangan ekspos ke internet
- ❌ Jangan pakai di production
- ✅ Hanya untuk local/WiFi testing
- ✅ Set APP_DEBUG=false untuk production

---

## 🚀 Next Steps

1. ✅ Setup sesuai panduan
2. ✅ Test dari laptop: `http://localhost:8000`
3. ✅ Test dari HP: `http://192.168.x.x:8000`
4. ✅ Mulai development

---

📖 **Untuk referensi lengkap:** Baca file `PANDUAN_AKSES_JARINGAN.md`

---

Saran: **Simpan atau print file ini untuk referensi cepat! 🎯**
