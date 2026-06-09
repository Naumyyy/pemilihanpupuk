Param(
    [int]$Port = 8000
)

function Get-LocalIPv4 {
    # Coba gunakan Get-NetIPAddress (PowerShell modern)
    $ips = @()
    try {
        $ips = Get-NetIPAddress -AddressFamily IPv4 -ErrorAction Stop | Where-Object {
            $_.IPAddress -ne '127.0.0.1' -and $_.IPAddress -notmatch '^169\.254' -and $_.InterfaceOperationalStatus -eq 'Up'
        } | Select-Object -ExpandProperty IPAddress
    } catch {
        # fallback ke parsing ipconfig jika Get-NetIPAddress tidak tersedia
        $ips = (ipconfig) | Select-String 'IPv4' | ForEach-Object { ($_ -split ':')[-1].Trim() }
    }
    return $ips | Where-Object { $_ -and $_ -notmatch '^169\.254' } | Select-Object -First 1
}

$ip = Get-LocalIPv4

if (-not $ip) {
    Write-Host "Tidak dapat menemukan IP lokal. Pastikan tersambung ke WiFi atau jaringan lokal." -ForegroundColor Yellow
    exit 1
}

Write-Host "Akses dari perangkat lain di jaringan lokal:" -ForegroundColor Green
Write-Host "  http://$ip:$Port" -ForegroundColor Cyan

if (-Not (Test-Path .\artisan)) {
    Write-Host "File 'artisan' tidak ditemukan. Jalankan skrip ini dari root proyek Laravel." -ForegroundColor Red
    exit 1
}

Write-Host "Menjalankan: php artisan serve --host=0.0.0.0 --port=$Port" -ForegroundColor Green
php artisan serve --host=0.0.0.0 --port=$Port
