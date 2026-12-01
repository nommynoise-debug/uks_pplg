<#
.SYNOPSIS
    Real-time File Change Watcher untuk project UKS Lulu Sehat.
    Menampilkan setiap file yang dibuat, diubah, dihapus, atau di-rename secara langsung di terminal.
#>

param(
    [string]$Path = (Get-Location).Path,
    [int]$MaxSeconds = 0
)

$ErrorActionPreference = 'Stop'
$rootPath = (Resolve-Path $Path).Path
$ignoredPattern = '(^|\\)(vendor|node_modules|\.git|storage\\framework|storage\\logs|bootstrap\\cache)(\\|$)'

Write-Host ""
Write-Host "==============================================================" -ForegroundColor DarkGreen
Write-Host "  UKS LULU SEHAT — LIVE FILE CHANGE WATCHER" -ForegroundColor Green
Write-Host "==============================================================" -ForegroundColor DarkGreen
Write-Host "  Memantau folder : $rootPath" -ForegroundColor Gray
Write-Host "  Diabaikan       : vendor, node_modules, .git, storage/framework, storage/logs" -ForegroundColor DarkGray
Write-Host "  Tekan Ctrl+C untuk berhenti." -ForegroundColor Yellow
Write-Host "--------------------------------------------------------------" -ForegroundColor DarkGreen
Write-Host ""

$watcher = New-Object System.IO.FileSystemWatcher
$watcher.Path = $rootPath
$watcher.IncludeSubdirectories = $true
$watcher.NotifyFilter = [System.IO.NotifyFilters]'FileName, DirectoryName, LastWrite, Size'
$watcher.EnableRaisingEvents = $true

$lastEvents = @{}
$startedAt = Get-Date

try {
    while ($true) {
        if ($MaxSeconds -gt 0 -and ((Get-Date) - $startedAt).TotalSeconds -ge $MaxSeconds) {
            break
        }

        $result = $watcher.WaitForChanged([System.IO.WatcherChangeTypes]::All, 500)
        if ($result.TimedOut) {
            continue
        }

        $rel = $result.Name
        if (-not $rel -or ($rel -match $ignoredPattern)) {
            continue
        }

        $changeType = $result.ChangeType.ToString()
        $action = switch ($changeType) {
            'Created' { 'DIBUAT' }
            'Changed' { 'DIUBAH' }
            'Deleted' { 'DIHAPUS' }
            'Renamed' { 'RENAME' }
            default   { $changeType.ToUpper() }
        }
        $color = switch ($changeType) {
            'Created' { 'Green' }
            'Changed' { 'Yellow' }
            'Deleted' { 'Red' }
            'Renamed' { 'Cyan' }
            default   { 'White' }
        }

        # Debounce 400ms agar save editor tidak tercetak ganda
        $now = Get-Date
        $key = "$action|$rel"
        if ($lastEvents.ContainsKey($key) -and (($now - $lastEvents[$key]).TotalMilliseconds -lt 400)) {
            continue
        }
        $lastEvents[$key] = $now

        $extra = ""
        if ($changeType -eq 'Renamed' -and $result.OldName) {
            $extra = " (dari: $($result.OldName))"
        }

        $time = $now.ToString("HH:mm:ss")
        $tag = $action.PadRight(7)
        Write-Host "[$time] " -NoNewline -ForegroundColor DarkGray
        Write-Host "[$tag] " -NoNewline -ForegroundColor $color
        Write-Host "$rel$extra" -ForegroundColor White
    }
}
finally {
    $watcher.EnableRaisingEvents = $false
    $watcher.Dispose()
    Write-Host "`nWatcher dihentikan." -ForegroundColor DarkGray
}
