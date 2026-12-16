<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit(1);
require __DIR__.'/../src/bootstrap.php';
$s=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];$host=$s['history_db_host']??'127.0.0.1';$name=$s['history_db_name']??'calculadora_rtc';
if(!in_array($host,['127.0.0.1','localhost'],true)||!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$name))throw new RuntimeException('Banco local ou nome inválido.');
$db=new PDO('mysql:host='.$host.';port=3306;charset=utf8mb4',(string)($s['history_db_user']??'root'),(string)($s['history_db_password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec('CREATE DATABASE IF NOT EXISTS `'.$name.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db->exec('USE `'.$name.'`');
$applied=Rtc\Services\HistoryMigrations::apply($db);
echo 'Banco de histórico atualizado: '.$name.' ('.count($applied)." migrações aplicadas).\n";
