Set-Location -LiteralPath $PSScriptRoot
if (Test-Path "$env:USERPROFILE\.config\herd-lite\bin") {
    $env:Path = "$env:USERPROFILE\.config\herd-lite\bin;$env:Path"
}
if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
    Write-Host 'PHP belum tersedia. Pasang PHP 8.3+ terlebih dahulu.'
    exit 1
}

Write-Host '=== PENGATURAN API AI - RATU SALON ==='
php artisan ai:atur --status
if ($LASTEXITCODE -ne 0) { exit 1 }

Write-Host ''
Write-Host '1. Isi / ganti API key'
Write-Host '2. Ganti model dan kualitas'
Write-Host '3. Hapus API key yang tersimpan'
Write-Host '0. Keluar'
$pilihan = Read-Host 'Pilih nomor'

switch ($pilihan) {
    '1' {
        Write-Host 'Tempel API key dengan klik kanan, lalu tekan Enter (kunci tidak terlihat di layar).'
        $secure = Read-Host 'API key' -AsSecureString
        # Dikirim lewat variabel lingkungan sementara agar kunci tidak muncul di baris perintah.
        $env:RATU_API_KEY = (New-Object System.Net.NetworkCredential('', $secure)).Password
        try { php artisan ai:atur --key } finally { Remove-Item Env:RATU_API_KEY -ErrorAction SilentlyContinue }
    }
    '2' {
        $model = Read-Host 'Nama model (Enter = tidak diganti)'
        $kualitas = Read-Host 'Kualitas: medium / high (Enter = tidak diganti)'
        php artisan ai:atur "--model=$model" "--quality=$kualitas"
    }
    '3' {
        if ((Read-Host 'Ketik YA untuk menghapus API key') -ceq 'YA') { php artisan ai:atur --hapus }
        else { Write-Host 'Dibatalkan.' }
    }
    default { Write-Host 'Tidak ada perubahan.' }
}
