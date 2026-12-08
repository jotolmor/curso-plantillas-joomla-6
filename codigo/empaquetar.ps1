# Crea los ZIP instalables de las plantillas del curso.
# Uso (desde esta carpeta):   .\empaquetar.ps1
# Resultado: dist\tpl_miplantilla.zip y dist\tpl_cassiopeia_mihija.zip
#
# Reglas de oro:
#  - templateDetails.xml debe quedar en la RAÍZ del ZIP, no dentro de una subcarpeta.
#  - Las rutas internas deben usar "/" (Compress-Archive de Windows PowerShell 5.1
#    usa "\" y eso da problemas al instalar en servidores Linux), por eso se usa .NET.

$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$base = $PSScriptRoot
$dist = Join-Path $base 'dist'
New-Item -ItemType Directory -Force -Path $dist | Out-Null

foreach ($tpl in @('miplantilla', 'cassiopeia_mihija')) {
    $origen  = (Resolve-Path (Join-Path $base $tpl)).Path
    $destino = Join-Path $dist "tpl_$tpl.zip"

    if (Test-Path $destino) { Remove-Item $destino -Force }

    $zip = [System.IO.Compression.ZipFile]::Open($destino, 'Create')
    try {
        Get-ChildItem $origen -Recurse -File | ForEach-Object {
            $relativa = $_.FullName.Substring($origen.Length + 1).Replace('\', '/')
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $relativa) | Out-Null
        }
    }
    finally {
        $zip.Dispose()
    }

    Write-Host "Creado: $destino"
}
