$ErrorActionPreference = 'Stop'
$projectRoot = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
$stateFile = Join-Path $projectRoot 'storage\app\demo-state.json'
$linkFile = Join-Path $projectRoot 'storage\app\public-link.txt'
if (-not (Test-Path -LiteralPath $stateFile)) {
    Write-Host 'The demo is not running.'
    exit 0
}
$state = Get-Content -LiteralPath $stateFile -Raw | ConvertFrom-Json
foreach ($service in @(@{ Id = $state.tunnelPid; Started = $state.tunnelStarted; Name = 'ssh' }, @{ Id = $state.phpPid; Started = $state.phpStarted; Name = 'php' })) {
    $process = Get-Process -Id $service.Id -ErrorAction SilentlyContinue
    # Do not stop unrelated processes if Windows has reused an old PID.
    if ($process -and $process.ProcessName -eq $service.Name -and $process.StartTime.ToUniversalTime().ToString('o') -eq $service.Started) {
        Stop-Process -Id $process.Id -Force
        Write-Host "Stopped $($service.Name)."
    }
}
Remove-Item -LiteralPath $stateFile -Force
if (Test-Path -LiteralPath $linkFile) { Remove-Item -LiteralPath $linkFile -Force }
$desktopLink = Join-Path ([Environment]::GetFolderPath('Desktop')) 'Arena Atlas - website.url'
if (Test-Path -LiteralPath $desktopLink) { Remove-Item -LiteralPath $desktopLink -Force }
Write-Host 'Sharing is stopped. The previous public link no longer opens this website.'
