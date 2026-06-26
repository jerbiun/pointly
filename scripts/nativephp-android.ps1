# Pointly — NativePHP Android setup & APK build
# Docs: https://nativephp.com/docs/mobile/1/getting-started/installation
#
# Prerequisites:
# - NativePHP Mobile license (https://nativephp.com)
# - PHP 8.3+ CLI
# - Android Studio + SDK (set ANDROID_HOME or NATIVEPHP_ANDROID_SDK_LOCATION)
# - JDK 17+
# - Copy auth.json.example -> auth.json with your license credentials

param(
    [ValidateSet('setup', 'run', 'apk', 'bundle', 'credentials')]
    [string]$Action = 'setup'
)

$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot\..

function Require-Command($name) {
    if (-not (Get-Command $name -ErrorAction SilentlyContinue)) {
        throw "Required command not found: $name"
    }
}

Require-Command php
Require-Command composer

if (-not (Test-Path 'auth.json') -and -not (Test-Path (Join-Path $env:APPDATA 'Composer\auth.json'))) {
    Write-Host "Create auth.json from auth.json.example with your NativePHP license." -ForegroundColor Yellow
    Write-Host "Username = purchase email, Password = license key"
    exit 1
}

if (-not (Test-Path '.env')) {
    Copy-Item '.env.example' '.env'
    php artisan key:generate
}

$envLines = @(
    'NATIVEPHP_APP_ID=tn.pointly.famille',
    'NATIVEPHP_APP_VERSION=DEBUG',
    'NATIVEPHP_APP_VERSION_CODE=1',
    'NATIVEPHP_APP_AUTHOR=Batal',
    'NATIVEPHP_START_URL=/login',
    'NATIVEPHP_DEEPLINK_SCHEME=pointly',
    'NATIVEPHP_DEEPLINK_HOST=pointly.family',
    'POINTLY_BUNDLE_ID=tn.pointly.famille'
)

foreach ($line in $envLines) {
    $key = ($line -split '=', 2)[0]
    if (-not (Select-String -Path '.env' -Pattern "^$key=" -Quiet)) {
        Add-Content '.env' $line
    }
}

switch ($Action) {
    'setup' {
        Write-Host 'Installing nativephp/mobile...' -ForegroundColor Cyan
        composer require nativephp/mobile

        Write-Host 'Running native:install (ICU required for Filament)...' -ForegroundColor Cyan
        php artisan native:install --force --with-icu

        Write-Host 'Building frontend assets...' -ForegroundColor Cyan
        npm run build

        Write-Host 'Setup complete. Run: .\scripts\nativephp-android.ps1 -Action run' -ForegroundColor Green
    }
    'run' {
        npm run build
        php artisan native:run android --start-url=/login
    }
    'credentials' {
        php artisan native:credentials android
    }
    'apk' {
        npm run build
        php artisan native:package android --build-type=release --no-tty
        $apk = 'nativephp\android\app\build\outputs\apk\release\app-release.apk'
        if (Test-Path $apk) {
            Write-Host "APK ready: $apk" -ForegroundColor Green
        }
    }
    'bundle' {
        npm run build
        php artisan native:package android --build-type=bundle --no-tty
        $aab = 'nativephp\android\app\build\outputs\bundle\release\app-release.aab'
        if (Test-Path $aab) {
            Write-Host "AAB ready: $aab" -ForegroundColor Green
        }
    }
}
