<#
Simple start script for Windows. It locates PHP (prefers XAMPP), runs migrations/seeders,
and starts PHP built-in server for quick local testing.

Usage:
  .\scripts\start.ps1

If PHP isn't found, add `C:\xampp\php` (or your PHP folder) to PATH or start via XAMPP Apache.
#>

$possible = @(
    'php',
        'C:\xampp\php\php.exe',
        'C:\php\php.exe',
        'C:\Program Files\php\php.exe'
)

function Find-Php {
    param($candidates)
    foreach ($p in $candidates) {
        if ($p -eq 'php') {
            $command = Get-Command php -ErrorAction SilentlyContinue
            if ($command) { return $command.Source }
            continue
        }

        if (Test-Path $p) {
            & $p -v *> $null
            if ($LASTEXITCODE -eq 0) { return $p }
        }
    }
    return $null
}

$php = Find-Php $possible
if (-not $php) {
    Write-Host "PHP executable not found. Please ensure XAMPP is installed and add C:\xampp\php to PATH, or run via XAMPP Apache." -ForegroundColor Red
    exit 1
}

Write-Host "Using PHP: $php" -ForegroundColor Green

# Run migrations and seeds if scripts exist
if (Test-Path "scripts/migrate.php") {
    Write-Host "Running migrations..."
    & $php scripts/migrate.php
}
if (Test-Path "scripts/seed.php") {
    Write-Host "Creating admin user (seed)..."
    & $php scripts/seed.php
}

Write-Host "Starting PHP built-in server at http://localhost:8000 (press Ctrl+C to stop)" -ForegroundColor Cyan
& $php -S localhost:8000 -t public
