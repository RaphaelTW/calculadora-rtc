@echo off
cd /d "%~dp0"
echo Inicie o Apache pelo painel do XAMPP se ainda estiver parado.
echo Motores: scripts\iniciar-motores.ps1 usa a distribuicao WSL calculadora existente.
for %%I in ("%~dp0.") do set "RTC_FOLDER=%%~nxI"
start "" "http://localhost/%RTC_FOLDER%/"
