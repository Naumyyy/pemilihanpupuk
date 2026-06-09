# 🔥 Panduan Firewall: Allow Port 8000 di Windows

## 📋 Daftar Isi
1. Allow via GUI (Mudah)
2. Allow via PowerShell (Cepat)
3. Troubleshooting

---

## ✅ Metode 1: Allow via GUI Windows (Paling Mudah)

### Langkah-langkah:

1. **Buka Windows Defender Firewall**
   - Ketik di Start Menu: `Firewall`
   - Klik: `Windows Defender Firewall`

2. **Klik "Allow an app through firewall"**
   - Di sebelah kiri, klik: `Allow an app through firewall`

3. **Klik "Change settings"**
   - Tombol di atas, klik: `Change settings`
   - (Mungkin butuh Administrator password)

4. **Klik "Allow another app"**
   - Di bawah, klik: `Allow another app...`

5. **Cari PHP.exe**
   - Klik: `Browse`
   - Arahkan ke: `C:\xampp\php\php.exe`
   - Klik: `Add`

   **Jika tidak menemukan PHP.exe:**
   - Klik: `Browse` → Folder XAMPP → `php` folder
   - Cari file: `php.exe`

6. **Centang "Public"**
   - Di list aplikasi, cari: `php.exe` atau `PHP`
   - ✅ Centang kolom **Public**
   - Klik: `OK`

7. **Selesai!**
   - Tutup Windows Defender Firewall
   - Restart server Laravel jika perlu

---

## ⚡ Metode 2: Allow via PowerShell (Lebih Cepat)

1. **Buka PowerShell sebagai Administrator**
   - Klik Start Menu
   - Ketik: `PowerShell`
   - Klik kanan → `Run as Administrator`
   - Klik: `Yes` jika ada popup

2. **Jalankan perintah ini:**

```powershell
# Create inbound rule untuk port 8000
New-NetFirewallRule -DisplayName "Laravel Port 8000" `
  -Direction Inbound `
  -Action Allow `
  -Protocol TCP `
  -LocalPort 8000 `
  -Profile @('Public','Private')
```

3. **Tunggu sampai selesai**
   - Output: `True` = berhasil
   - Output: `False` = error

---

## 🔍 Metode 3: Verify (Cek Apakah Berhasil)

### Via PowerShell:
```powershell
# Cek rule yang sudah dibuat
Get-NetFirewallRule -DisplayName "*Laravel*" | Format-Table

# Atau cek semua rule untuk port 8000
Get-NetFirewallRule | Where-Object {$_.LocalPort -eq 8000}
```

### Via Command Prompt:
```bash
# Cek port 8000 listening
netstat -ano | findstr :8000

# Seharusnya ada output seperti:
# TCP    0.0.0.0:8000    0.0.0.0:0    LISTENING    12345
```

---

## ❌ Troubleshooting Firewall

### Problem 1: Error saat jalankan PowerShell Command

**Error:** `Cannot find path 'C:\xampp\php\php.exe'`

**Solusi:**
- Cek path XAMPP Anda: `C:\xampp\php\` atau `C:\Program Files\XAMPP\php\`
- Gunakan path yang benar dalam command
- Atau gunakan GUI Method (Metode 1) lebih mudah

---

### Problem 2: Masih Tidak Bisa Akses dari HP Setelah Allow Firewall

**Cek:**
1. IP Address Laptop sudah benar? (bukan localhost)
   ```powershell
   ipconfig | Select-String "IPv4 Address"
   ```

2. Server Laravel masih running?
   - Lihat di PowerShell/CMD, harus ada output running

3. HP dan Laptop WiFi yang sama?
   - Ping test: `ping [IP-LAPTOP]`

4. Ada Multiple Firewall?
   - Antivirus (Avast, Kaspersky, McAfee) juga punya firewall
   - Allow di antivirus juga

---

### Problem 3: Masih Tidak Bisa Padahal Firewall Sudah Allow

**Cek Ini:**
```powershell
# 1. Lihat status firewall per profile
Get-NetFirewallProfile

# 2. Disable firewall temporarily (untuk test)
Set-NetFirewallProfile -Profile Domain,Public,Private -Enabled $false

# 3. Test dari HP - bisa?
# 4. Jika bisa, firewall memang masalah, enable kembali:
Set-NetFirewallProfile -Profile Domain,Public,Private -Enabled $true

# 5. Jika masih tidak bisa, masalah bukan firewall
```

---

### Problem 4: "Access Denied" saat jalankan PowerShell Command

**Solusi:**
- PowerShell harus dijalankan sebagai **Administrator**
- Klik Start → ketik `PowerShell`
- Klik kanan → `Run as Administrator`
- Klik `Yes`

---

## 🎯 Checklist Firewall

```
☐ PowerShell dibuka sebagai Administrator
☐ Port 8000 sudah di-allow atau PHP.exe sudah di-allow
☐ Firewall status: Public dan Private sama-sama allow
☐ Antivirus firewall juga sudah di-allow (jika ada)
☐ Server Laravel masih running
☐ IP Address sudah dicek (ipconfig)
☐ HP terhubung ke WiFi yang sama
☐ Test akses dari HP: http://[IP]:8000
```

---

## 💡 Alternatif jika Firewall Tetap Repot

### A. Disable Firewall Sementara (⚠️ Hanya untuk Testing)
```powershell
# Disable (Administrator needed)
netsh advfirewall set allprofiles state off

# Re-enable
netsh advfirewall set allprofiles state on
```

⚠️ **PENTING:** Jangan biarkan firewall disable untuk jangka panjang!

### B. Gunakan Firewall Hole Punching
Beberapa router WiFi bisa "punch hole" untuk port. Tanya router support.

### C. Gunakan VPN Internal
Jika WiFi kampus/kantor ketat, gunakan VPN internal perusahaan.

---

## 📚 Referensi Lengkap
- [Microsoft Firewall Documentation](https://docs.microsoft.com/windows/security/threat-protection/windows-defender-firewall/)
- [PowerShell NetFirewall Cmdlets](https://docs.microsoft.com/powershell/module/netsecurity/)

---

✅ **Sekarang port 8000 sudah buka untuk akses dari jaringan lokal!**
