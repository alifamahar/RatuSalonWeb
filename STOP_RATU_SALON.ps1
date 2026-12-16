$pidFile = Join-Path $PSScriptRoot 'storage\app\processes.txt'
if (-not (Test-Path $pidFile)) {
    Write-Host 'Tidak ada proses yang tercatat.'
    return
}

function Stop-PhpTree([int]$processId) {
    Get-CimInstance Win32_Process -Filter "ParentProcessId = $processId" -ErrorAction SilentlyContinue |
        ForEach-Object { Stop-PhpTree $_.ProcessId }
    $process = Get-Process -Id $processId -ErrorAction SilentlyContinue
    if ($process -and $process.ProcessName -eq 'php') {
        Stop-Process -Id $process.Id -Force
    }
}

foreach ($processId in Get-Content $pidFile) {
    Stop-PhpTree ([int]$processId)
}
Remove-Item -LiteralPath $pidFile
Write-Host 'Ratu Salon dihentikan.'
