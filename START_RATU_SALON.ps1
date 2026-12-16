$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (Test-Path "$env:USERPROFILE\.config\herd-lite\bin") {
    $env:Path = "$env:USERPROFILE\.config\herd-lite\bin;$env:Path"
}
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    throw 'PHP belum tersedia. Pasang PHP 8.3+ terlebih dahulu.'
}
if (-not (Test-Path (Join-Path $PSScriptRoot 'vendor\autoload.php'))) {
    throw 'Folder vendor belum ada. Jalankan "composer install" di folder ini.'
}

php artisan config:clear | Out-Null
php artisan migrate --force | Out-Null

# Server bawaan PHP + router Laravel. Batas unggah dinaikkan agar foto hingga 5 MB diterima
# dan waktu eksekusi cukup untuk menunggu OpenAI (hingga 4 menit).
# Di Windows, server PHP lain (mis. versi standalone) bisa memakai port yang sama tanpa error,
# jadi pilih port pertama yang benar-benar kosong mulai dari 8000.
$port = 8000
while (Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue) {
    $port++
    if ($port -gt 8099) { throw 'Tidak ada port kosong antara 8000-8099.' }
}
$url = "http://127.0.0.1:$port"
$public = Join-Path $PSScriptRoot 'public'
$router = Join-Path $PSScriptRoot 'vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php'
$serverArgs = @(
    '-d', 'upload_max_filesize=6M', '-d', 'post_max_size=8M', '-d', 'max_execution_time=300', '-d', 'memory_limit=512M',
    '-S', "127.0.0.1:$port", '-t', "`"$public`"", "`"$router`""
)
$server = Start-Process php -ArgumentList $serverArgs -WorkingDirectory $public -WindowStyle Hidden -PassThru
# Penjadwal: menghapus foto try-on yang berumur lebih dari 30 menit (tiap 5 menit).
$scheduler = Start-Process php -ArgumentList @('artisan', 'schedule:work') -WorkingDirectory $PSScriptRoot -WindowStyle Hidden -PassThru

Start-Sleep -Seconds 2
$server.Refresh()
if ($server.HasExited) {
    Stop-Process -Id $scheduler.Id -Force -ErrorAction SilentlyContinue
    throw "Server gagal berjalan di port $port."
}
@($server.Id, $scheduler.Id) | Set-Content (Join-Path $PSScriptRoot 'storage\app\processes.txt')

if ($env:RATU_NO_BROWSER -ne '1') {
    Start-Process "$url/"
}
Write-Host "Ratu Salon berjalan pada $url/"
Write-Host 'API key AI diisi lewat ATUR_API_AI.bat.'
