param([int]$Port = 8088)

$ErrorActionPreference = 'Stop'
$projectRoot = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
Set-Location -LiteralPath $projectRoot
$toolsDir = Join-Path $projectRoot 'tools'
$stateFile = Join-Path $projectRoot 'storage\app\demo-state.json'
$linkFile = Join-Path $projectRoot 'storage\app\public-link.txt'
$phpProcess = $null
$tunnelProcess = $null

if (Test-Path -LiteralPath $stateFile) {
    $previous = Get-Content -LiteralPath $stateFile -Raw | ConvertFrom-Json
    $running = Get-Process -Id $previous.phpPid -ErrorAction SilentlyContinue
    $tunnel = Get-Process -Id $previous.tunnelPid -ErrorAction SilentlyContinue
    if ($running -and $running.ProcessName -eq 'php' -and $running.StartTime.ToUniversalTime().ToString('o') -eq $previous.phpStarted -and $tunnel -and $tunnel.ProcessName -eq 'ssh' -and $tunnel.StartTime.ToUniversalTime().ToString('o') -eq $previous.tunnelStarted) {
        Write-Host 'The demo is already running. Current link:' -ForegroundColor Yellow
        if (Test-Path -LiteralPath $linkFile) { Get-Content -LiteralPath $linkFile }
        Write-Host 'Use stop-site.cmd before starting a new session.'
        exit 0
    }
    & (Join-Path $PSScriptRoot 'stop-demo.ps1')
}

try {
    $phpPath = (Get-Command php.exe -ErrorAction Stop).Source
    New-Item -ItemType Directory -Force -Path $toolsDir | Out-Null
    $sshPath = (Get-Command ssh.exe -ErrorAction Stop).Source
    $keyPath = Join-Path $toolsDir 'demo-key'
    if (-not (Test-Path -LiteralPath $keyPath)) {
        & ssh-keygen.exe -t ed25519 -f $keyPath -N '""' -q
        if ($LASTEXITCODE -ne 0) { throw 'Could not generate a local tunnel key.' }
    }
    $caPath = Join-Path $toolsDir 'cacert.pem'
    if (-not (Test-Path -LiteralPath $caPath)) {
        Invoke-WebRequest -UseBasicParsing -Uri 'https://curl.se/ca/cacert.pem' -OutFile $caPath
    }

    # These settings apply only to this launch and its child processes.
    $env:APP_ENV = 'production'
    $env:APP_DEBUG = 'false'
    $env:SESSION_SECURE_COOKIE = 'true'
    $env:NEWS_CA_BUNDLE = $caPath
    $env:APP_URL = "http://127.0.0.1:$Port"
    & $phpPath artisan config:clear
    if ($LASTEXITCODE -ne 0) { throw 'Laravel configuration could not be cleared.' }
    & $phpPath artisan migrate --force
    if ($LASTEXITCODE -ne 0) { throw 'Database migration failed.' }

    $listener = Get-NetTCPConnection -State Listen -LocalPort $Port -ErrorAction SilentlyContinue
    if ($listener) { throw "Port $Port is already in use. Stop the previous server first." }
    $router = Join-Path $projectRoot 'vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php'
    $phpOut = Join-Path $projectRoot 'storage\logs\demo-server.log'
    $phpErr = Join-Path $projectRoot 'storage\logs\demo-server-error.log'
    $phpProcess = Start-Process -FilePath $phpPath -ArgumentList @('-S', "127.0.0.1:$Port", '-t', "`"$projectRoot\public`"", "`"$router`"") -WorkingDirectory (Join-Path $projectRoot 'public') -WindowStyle Hidden -PassThru -RedirectStandardOutput $phpOut -RedirectStandardError $phpErr
    $ready = $false
    for ($i = 0; $i -lt 20; $i++) {
        Start-Sleep -Milliseconds 400
        try {
            $response = Invoke-WebRequest -UseBasicParsing -Uri "http://127.0.0.1:$Port/up" -TimeoutSec 2
            if ($response.StatusCode -eq 200) { $ready = $true; break }
        } catch { }
        if ($phpProcess.HasExited) { break }
    }
    if (-not $ready) { throw 'Laravel did not start. See storage/logs/demo-server-error.log.' }

    $tunnelOut = Join-Path $projectRoot 'storage\logs\demo-tunnel.log'
    $tunnelErr = Join-Path $projectRoot 'storage\logs\demo-tunnel-error.log'
    $knownHosts = Join-Path $toolsDir 'demo-known-hosts'
    $tunnelProcess = Start-Process -FilePath $sshPath -ArgumentList @('-p', '443', '-T', '-i', "`"$keyPath`"", '-o', 'IdentitiesOnly=yes', '-o', 'BatchMode=yes', '-o', 'StrictHostKeyChecking=accept-new', '-o', "`"UserKnownHostsFile=$knownHosts`"", '-o', 'ExitOnForwardFailure=yes', '-o', 'ServerAliveInterval=30', '-o', 'ServerAliveCountMax=3', '-o', 'ConnectTimeout=15', '-R', "0:127.0.0.1:$Port", 'free@a.pinggy.io', 'x:passpreflight') -WorkingDirectory $projectRoot -WindowStyle Hidden -PassThru -RedirectStandardOutput $tunnelOut -RedirectStandardError $tunnelErr

    $publicUrl = $null
    Write-Host 'Waiting for a free public HTTPS link...'
    for ($i = 0; $i -lt 100; $i++) {
        Start-Sleep -Milliseconds 500
        $log = (Get-Content -LiteralPath $tunnelOut -Raw -ErrorAction SilentlyContinue)
        $match = [regex]::Match(('' + $log), 'https://[a-z0-9-]+\.run\.pinggy-free\.link')
        if ($match.Success) { $publicUrl = $match.Value; break }
        if ($tunnelProcess.HasExited) { break }
    }
    if (-not $publicUrl) { throw 'No tunnel link received. Check storage/logs/demo-tunnel-error.log and your Internet connection.' }

    $reachable = $false
    for ($i = 0; $i -lt 5; $i++) {
        # Use PHP's OpenSSL client instead of Schannel (used by both Windows
        # PowerShell and system curl). Certificate verification stays enabled.
        & $phpPath (Join-Path $PSScriptRoot 'check-public.php') "$publicUrl/up" $caPath
        if ($LASTEXITCODE -eq 0) { $reachable = $true; break }
        if ($tunnelProcess.HasExited -or $phpProcess.HasExited) { break }
        Start-Sleep -Milliseconds 1000
    }
    if (-not $reachable) { throw 'The public health check failed. The demo was stopped; try starting it again.' }

    $state = @{
        phpPid = $phpProcess.Id
        phpStarted = $phpProcess.StartTime.ToUniversalTime().ToString('o')
        tunnelPid = $tunnelProcess.Id
        tunnelStarted = $tunnelProcess.StartTime.ToUniversalTime().ToString('o')
        port = $Port
        url = $publicUrl
    }
    $state | ConvertTo-Json | Set-Content -LiteralPath $stateFile -Encoding UTF8
    [IO.File]::WriteAllText($linkFile, $publicUrl + [Environment]::NewLine, [Text.UTF8Encoding]::new($false))
    $desktopLink = Join-Path ([Environment]::GetFolderPath('Desktop')) 'Arena Atlas - website.url'
    [IO.File]::WriteAllText($desktopLink, "[InternetShortcut]`r`nURL=$publicUrl`r`n", [Text.UTF8Encoding]::new($false))
    Write-Host ''
    Write-Host "PUBLIC LINK: $publicUrl" -ForegroundColor Green
    Write-Host 'Copy this link and send it to your teacher. It may take a few seconds to become reachable.'
    Write-Host 'Keep this computer awake and connected to the Internet. You may close this terminal.'
    Write-Host 'Free Pinggy sessions expire after 60 minutes. Stop/start the demo to get a new link.'
    Write-Host 'To stop sharing: double-click stop-site.cmd.'
    Write-Host "The link is also saved in: $linkFile"
} catch {
    if ($tunnelProcess -and -not $tunnelProcess.HasExited) { Stop-Process -Id $tunnelProcess.Id -Force }
    if ($phpProcess -and -not $phpProcess.HasExited) { Stop-Process -Id $phpProcess.Id -Force }
    throw
}
