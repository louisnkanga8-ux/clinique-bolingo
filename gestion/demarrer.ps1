# Le même serveur sert le site patient et l’espace du personnel.
$ErrorActionPreference = 'Stop'
$local = Join-Path $env:USERPROFILE 'Documents\Codex\Bolingo-local\Demarrer-Bolingo.ps1'
if (Test-Path -LiteralPath $local) {
    & $local | Out-Null
}
Start-Process 'http://127.0.0.1:8877/gestion/'
