# Script PowerShell untuk Menjalankan Laravel Server dengan IP Address Otomatis
# File: run-server.ps1
# Cara menjalankan: .\run-server.ps1

# Set working directory ke project Laravel
$ProjectPath = "c:\xampp\htdocs\SPK_PUPUK_KEDELAI"
Set-Location $ProjectPath

# Clear screen
Clear-Host

# Display header
Write-Host "╔════════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║     Laravel Server - Akses dari Jaringan WiFi Local          ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# ============================================================
# 1. Tampilkan IP Address Lokal
# ============================================================
Write-Host "📡 INFORMASI JARINGAN ANDA:" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────────" -ForegroundColor Gray

# Dapatkan semua IP addresses
$IPAddresses = Get-NetIPAddress -AddressFamily IPv4 -Type Unicast | Where-Object {
    $_.InterfaceAlias -notmatch "Loopback" -and
    $_.IPAddress -ne "127.0.0.1"
}

if ($IPAddresses) {
    $count = 1
    foreach ($ip in $IPAddresses) {
        $interfaceAlias = $ip.InterfaceAlias
        $ipAddress = $ip.IPAddress
        
        Write-Host "  $count. Interface: $interfaceAlias" -ForegroundColor Green
        Write-Host "     IP Address: $ipAddress" -ForegroundColor Green
        Write-Host ""
        
        $count++
    }
} else {
    Write-Host "⚠️  Tidak ditemukan IP Address aktif!" -ForegroundColor Red
    Write-Host "   Pastikan Anda sudah terhubung ke WiFi" -ForegroundColor Red
    exit
}

# Gunakan IP pertama yang ditemukan
$SelectedIP = $IPAddresses[0].IPAddress
$SelectedInterface = $IPAddresses[0].InterfaceAlias

Write-Host "✅ IP yang akan digunakan: $SelectedIP (Interface: $SelectedInterface)" -ForegroundColor Green
Write-Host ""

# ============================================================
# 2. Tampilkan Informasi Server
# ============================================================
Write-Host "🚀 KONFIGURASI SERVER:" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────────" -ForegroundColor Gray
Write-Host "  Host    : 0.0.0.0 (Akses publik di jaringan lokal)" -ForegroundColor Cyan
Write-Host "  Port    : 8000" -ForegroundColor Cyan
Write-Host "  Project : $ProjectPath" -ForegroundColor Cyan
Write-Host ""

# ============================================================
# 3. Tampilkan URL yang Bisa Diakses
# ============================================================
Write-Host "📱 URL UNTUK AKSES:" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────────" -ForegroundColor Gray
Write-Host "  Dari Laptop Ini:" -ForegroundColor White
Write-Host "    🔗 http://localhost:8000" -ForegroundColor Green
Write-Host ""
Write-Host "  Dari HP/Perangkat Lain (WiFi yang Sama):" -ForegroundColor White
Write-Host "    🔗 http://$SelectedIP`:8000" -ForegroundColor Green
Write-Host ""

# ============================================================
# 4. Cek Status Firewall
# ============================================================
Write-Host "🔥 STATUS FIREWALL:" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────────" -ForegroundColor Gray

$FirewallStatus = Get-NetFirewallProfile -Profile @('Domain', 'Public', 'Private') | 
    Select-Object Name, Enabled

foreach ($fw in $FirewallStatus) {
    $status = if ($fw.Enabled) { "🔴 AKTIF" } else { "🟢 NONAKTIF" }
    Write-Host "  $($fw.Name): $status" -ForegroundColor Cyan
}

Write-Host ""
Write-Host "⚠️  Jika firewall aktif, mungkin perlu allow port 8000" -ForegroundColor Yellow
Write-Host "   Lihat: PANDUAN_AKSES_JARINGAN.md → Troubleshooting" -ForegroundColor Yellow
Write-Host ""

# ============================================================
# 5. Cek apakah port 8000 sudah digunakan
# ============================================================
Write-Host "🔌 CEK PORT 8000:" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────────" -ForegroundColor Gray

$PortInUse = Get-NetTCPConnection -LocalPort 8000 -ErrorAction SilentlyContinue

if ($PortInUse) {
    Write-Host "  ⚠️  Port 8000 sudah digunakan oleh proses lain!" -ForegroundColor Red
    Write-Host "  Process ID: $($PortInUse[0].OwningProcess)" -ForegroundColor Red
    Write-Host ""
    Write-Host "  Solusi: Gunakan port lain atau tutup aplikasi yang menggunakan port 8000" -ForegroundColor Yellow
    Write-Host ""
    
    $useAltPort = Read-Host "  Gunakan port alternatif? (3000/5000/8080) [default: 3000]"
    if ($useAltPort -eq "") {
        $useAltPort = "3000"
    }
} else {
    Write-Host "  ✅ Port 8000 tersedia" -ForegroundColor Green
    Write-Host ""
    $useAltPort = "8000"
}

# ============================================================
# 6. Instruksi Penting
# ============================================================
Write-Host "📋 INSTRUKSI PENTING:" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────────" -ForegroundColor Gray
Write-Host "  1. ✅ Pastikan HP terhubung ke WiFi YANG SAMA dengan Laptop" -ForegroundColor White
Write-Host "  2. ✅ Jika firewall aktif, allow port $useAltPort di Windows Defender" -ForegroundColor White
Write-Host "  3. ✅ Server akan berjalan sampai Anda tekan CTRL+C" -ForegroundColor White
Write-Host "  4. ✅ Untuk hentikan server: Tekan CTRL+C" -ForegroundColor White
Write-Host ""

# ============================================================
# 7. Jalankan Server Laravel
# ============================================================
Write-Host "════════════════════════════════════════════════════════════════" -ForegroundColor Cyan
Write-Host ""
Write-Host "🎯 Menjalankan server pada port $useAltPort..." -ForegroundColor Green
Write-Host ""
Write-Host "════════════════════════════════════════════════════════════════" -ForegroundColor Cyan
Write-Host ""

# Run Laravel serve
if ($useAltPort -eq "8000") {
    & php artisan serve --host=0.0.0.0 --port=8000
} else {
    & php artisan serve --host=0.0.0.0 --port=$useAltPort
}
