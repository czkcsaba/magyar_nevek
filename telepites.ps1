# Egylépéses telepítés egy ÚJ Laravel 11 projektbe.
# Előfeltétel: composer és PHP 8.2 vagy újabb.
$ErrorActionPreference = 'Stop'
$forras = Split-Path -Parent $MyInvocation.MyCommand.Path
$cel = Join-Path (Split-Path -Parent $forras) 'magyarnevek-kliens'

if (Test-Path $cel) {
    throw "A mappa mar letezik: $cel . Biztonsagi okbol nem irom felul."
}

composer create-project laravel/laravel $cel '^11.0'
if ($LASTEXITCODE -ne 0) { throw 'A Laravel projekt letrehozasa nem sikerult.' }

foreach ($mappa in @('app', 'config', 'public', 'resources', 'routes', 'tests')) {
    Copy-Item -Path (Join-Path $forras "$mappa/*") -Destination (Join-Path $cel $mappa) -Recurse -Force
}

Write-Host "KESZ! Projekt: $cel" -ForegroundColor Green
Write-Host '1. Nyisd meg a projektet VS Code-ban.'
Write-Host '2. A .env vegere masold a .env.kiegeszites.txt negy beallitasat (valodi API-kulccsal).'
Write-Host '3. php artisan optimize:clear'
Write-Host '4. php artisan serve'
