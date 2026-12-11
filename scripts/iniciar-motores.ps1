param([string]$Distribuicao='calculadora')
$ErrorActionPreference='Stop'
$workspace=Split-Path -Parent $PSScriptRoot
$linuxWorkspace='/'+$workspace.Substring(0,1).ToLower()+$workspace.Substring(2).Replace('\','/')
$runtime='/tmp/rtc-calculadora-tributaria'
# Pacotes oficiais preservados no projeto; cópia temporária para o filesystem Linux evita I/O lento em JAR sobre NTFS.
$regular=Join-Path $workspace 'tools/official/regular/api-regime-geral.jar'
$simples=Join-Path $workspace 'tools/official/simples/api-simples-nacional.jar'
if(!(Test-Path -LiteralPath $regular) -or !(Test-Path -LiteralPath $simples)){throw 'Baixe os pacotes oficiais conforme docs/integracao/MOTOR_OFFLINE.md.'}
$prepare='mkdir -p '+$runtime+'/calculadora/db; cp "'+$linuxWorkspace+'/tools/official/regular/api-regime-geral.jar" '+$runtime+'/api-regime-geral.jar; cp "'+$linuxWorkspace+'/tools/official/simples/api-simples-nacional.jar" '+$runtime+'/api-simples-nacional.jar; cp "'+$linuxWorkspace+'/tools/official/regular/calculadora/db/calculadora-pro.db" '+$runtime+'/calculadora/db/calculadora-pro.db'
$running=$false
foreach($probe in @('http://127.0.0.1:8080/api/calculadora/dados-abertos/versao','http://127.0.0.1:8082/api/versao')){
    try{$null=Invoke-RestMethod -Uri $probe -TimeoutSec 2;$running=$true}catch{}
}
if(!$running){
    & wsl.exe -d $Distribuicao -- su-exec calculadora sh -lc $prepare
    if($LASTEXITCODE -ne 0){throw 'Falha ao preparar os artefatos no WSL.'}
}
foreach($engine in @(@{Port=8080;Jar='api-regime-geral.jar';Name='regular';Probe='/api/calculadora/dados-abertos/versao'},@{Port=8082;Jar='api-simples-nacional.jar';Name='simples';Probe='/api/versao'})){
    try { $response=Invoke-RestMethod -Uri ('http://127.0.0.1:'+$engine.Port+$engine.Probe) -TimeoutSec 3; Write-Output ($engine.Name+': '+$response.versaoApp); continue } catch {}
    $arguments=@('-d',$Distribuicao,'--cd',$runtime,'--','su-exec','calculadora','/opt/java/openjdk/bin/java','-Djava.net.preferIPv4Stack=true','-XX:-UseBASE64Intrinsics','-jar',$engine.Jar,'--spring.profiles.active=offline',('--server.port='+$engine.Port))
    Start-Process -FilePath 'wsl.exe' -ArgumentList $arguments -WindowStyle Hidden -RedirectStandardOutput (Join-Path $workspace ('logs/motor-'+$engine.Name+'.log')) -RedirectStandardError (Join-Path $workspace ('logs/motor-'+$engine.Name+'.err'))
    Write-Output ('Iniciado '+$engine.Name+'. Aguarde a inicialização e use Testar conexões na aplicação.')
}
