$ErrorActionPreference = 'Stop'
$projectRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$schemaRoot = Join-Path $projectRoot 'schemas\xsd\nf3e'
$manifest = Get-Content -LiteralPath (Join-Path $schemaRoot 'manifest.json') -Raw | ConvertFrom-Json
Add-Type -AssemblyName System.IO.Compression.FileSystem
foreach ($package in $manifest.packages) {
    if ($package.directory -notin @('nt2026004-1.02') -or $package.source -notlike 'https://dfe-portal.svrs.rs.gov.br/NF3E/DownloadArquivoEstatico/*') {
        throw 'Pacote fora das origens e versões permitidas.'
    }
    $archivePath = Join-Path $projectRoot ('storage\nf3e-xsd-' + [guid]::NewGuid().ToString('N') + '.zip')
    $destination = [IO.Path]::GetFullPath((Join-Path $schemaRoot $package.directory)) + [IO.Path]::DirectorySeparatorChar
    try {
        Invoke-WebRequest -Uri $package.source -OutFile $archivePath
        if ((Get-FileHash -LiteralPath $archivePath -Algorithm SHA256).Hash -ne $package.sha256) {
            throw 'Hash divergente. Revise a fonte e o manifesto; nenhum schema será substituído.'
        }
        $archive = [IO.Compression.ZipFile]::OpenRead($archivePath)
        try {
            foreach ($entry in $archive.Entries) {
                if (-not $entry.Name) { continue }
                $targetPath = [IO.Path]::GetFullPath((Join-Path $destination $entry.Name))
                if (-not $targetPath.StartsWith($destination, [StringComparison]::OrdinalIgnoreCase)) {
                    throw 'Entrada do ZIP fora do diretório de schemas.'
                }
                if (-not $entry.Name) { continue }
                if ($targetPath -notlike '*.xsd') { continue }
                $stream = $entry.Open()
                $buffer = New-Object IO.MemoryStream
                try { $stream.CopyTo($buffer); $bytes = $buffer.ToArray() }
                finally { $stream.Dispose(); $buffer.Dispose() }
                if (Test-Path -LiteralPath $targetPath) {
                    $existingBytes = [IO.File]::ReadAllBytes($targetPath)
                    if ([Convert]::ToBase64String($existingBytes) -ne [Convert]::ToBase64String($bytes)) {
                        throw "Schema existente diverge do pacote oficial: $targetPath"
                    }
                } else {
                    [IO.Directory]::CreateDirectory([IO.Path]::GetDirectoryName($targetPath)) | Out-Null
                    [IO.File]::WriteAllBytes($targetPath, $bytes)
                }
            }
        } finally { $archive.Dispose() }
        Write-Output ('XSD NF3e ' + $package.directory + ' conferido e instalado.')
    } finally {
        if (Test-Path -LiteralPath $archivePath) { Remove-Item -LiteralPath $archivePath }
    }
}
