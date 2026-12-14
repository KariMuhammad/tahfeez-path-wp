$ErrorActionPreference = 'Stop'
Set-Location (Split-Path $PSScriptRoot -Parent)
function New-TpLocalPassword {
    return [guid]::NewGuid().ToString('N') + [guid]::NewGuid().ToString('N')
}
if (-not (Test-Path -LiteralPath .env)) {
    $settings = Get-Content -Raw .env.example
    foreach ($name in @('DB_PASSWORD','DB_ROOT_PASSWORD','ADMIN_PASSWORD')) {
        $settings = $settings.Replace("$name=", "$name=$(New-TpLocalPassword)")
    }
    Set-Content .env -Value $settings -Encoding ASCII
}
$config = ConvertFrom-StringData (Get-Content -Raw .env)
if (-not $config.ADMIN_PASSWORD) { throw 'Set ADMIN_PASSWORD in .env first.' }
docker compose up -d --wait
if ($LASTEXITCODE) { throw 'Local stack failed to start.' }
function Invoke-TpWp {
    docker compose run --rm --no-deps -T cli @args
    if ($LASTEXITCODE) { throw 'WP-CLI command failed.' }
}
docker compose run --rm --no-deps -T cli core is-installed
if ($LASTEXITCODE) {
    $config.ADMIN_PASSWORD | docker compose run --rm --no-deps -T cli core install "--url=http://localhost:$($config.WP_PORT)" "--title=Tahfeez Path" --admin_user=tpadmin --admin_email=admin@example.test --skip-email --prompt=admin_password *> $null
    if ($LASTEXITCODE) { throw 'WordPress installation failed.' }
    Invoke-TpWp option update blog_public 0
    Invoke-TpWp rewrite structure '/%postname%/' --hard
}
Invoke-TpWp theme activate tahfeez-path
Invoke-TpWp plugin activate tahfeez-path-core
Write-Host "Use Tahfeez Path > Setup and examples to create bilingual pages and menus."
Write-Host "Open http://localhost:$($config.WP_PORT) and sign in as tpadmin with ADMIN_PASSWORD from .env."
