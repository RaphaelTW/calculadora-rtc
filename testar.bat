@echo off
cd /d "%~dp0"
set "RTC_PHP=C:\xampp\php\php.exe"
"%RTC_PHP%" tests\imports.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\clients.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\calculations.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\guided.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\treatments.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\special-treatments.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\nfse-base.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\nfse.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\cte-simplificado.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\cte.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\nf3e.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\history-migrations.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\persistent-history.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\persistent-http.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\consumer-tickets.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\engine-updates.php
if errorlevel 1 exit /b 1
"%RTC_PHP%" tests\batch-http.php
if errorlevel 1 exit /b 1
echo Testes PHP concluidos. Os testes reais exigem Apache e motores locais ativos.
