<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\HistoryMigrations;
$cfg=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];
$db=new PDO('mysql:host=127.0.0.1;charset=utf8mb4',(string)($cfg['history_db_user']??'root'),(string)($cfg['history_db_password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$name='rtc_test_'.bin2hex(random_bytes(8));
$db->exec('CREATE DATABASE `'.$name.'` CHARACTER SET utf8mb4');$db->exec('USE `'.$name.'`');
function checkMigration(bool $ok,string $message):void{if(!$ok)throw new RuntimeException($message);echo "OK $message\n";}
try {
    $db->exec(file_get_contents(ROOT.'/database/migrations/001_criar_historico.sql'));
    $raw='{"valor":"12345678901234567890.01"}';
    $insert=$db->prepare('INSERT INTO calculos (id,calculado_em,ativo,desativado_em,resultado_json) VALUES (?, ?, ?, ?, ?)');
    $insert->execute([str_repeat('a',32),'2026-12-15 12:00:00.123456',1,null,$raw]);
    $insert->execute([str_repeat('b',32),'2026-12-15 13:00:00.654321',0,'2026-12-15 14:00:00.123456',$raw]);
    checkMigration(count(HistoryMigrations::apply($db))===3,'Três migrações aplicadas sobre estrutura antiga');
    $rows=$db->query('SELECT * FROM calculos ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    checkMigration((string)$rows[0]['id']==='1'&&(string)$rows[1]['id']==='2','IDs existentes convertidos para sequência');
    checkMigration($rows[0]['legacy_id']===str_repeat('a',32)&&$rows[1]['legacy_id']===str_repeat('b',32)&&$rows[0]['resultado_json']===$raw&&$rows[1]['resultado_json']===$raw,'IDs antigos e JSON preservados integralmente');
    checkMigration((string)$rows[1]['ativo']==='0'&&$rows[1]['desativado_em']==='2026-12-15 14:00:00.123456','Desativação e precisão de datas preservadas');
    checkMigration(HistoryMigrations::apply($db)===[],'Reexecução não reaplica migrações');
    $db->prepare('INSERT INTO calculos (calculado_em,resultado_json) VALUES (UTC_TIMESTAMP(6),?)')->execute([$raw]);
    checkMigration($db->lastInsertId()==='3','Novo ID continua a sequência');
    foreach(["UPDATE calculos SET ativo=2 WHERE id=1","UPDATE calculos SET resultado_json='invalido' WHERE id=1"] as $sql){$failed=false;try{$db->exec($sql);}catch(PDOException){$failed=true;}checkMigration($failed,'Restrição de integridade rejeita dado inválido');}
    // Somente no banco descartável criado pelo teste.
    $db->exec('TRUNCATE TABLE calculos');$db->prepare('INSERT INTO calculos (calculado_em,resultado_json) VALUES (UTC_TIMESTAMP(6),?)')->execute([$raw]);
    checkMigration($db->lastInsertId()==='1','Limpeza definitiva reinicia sequência no banco de teste');
    $db->exec("UPDATE schema_migrations SET checksum=REPEAT('0',64) WHERE version='001_criar_historico.sql'");$failed=false;try{HistoryMigrations::apply($db);}catch(RuntimeException){$failed=true;}checkMigration($failed,'Checksum divergente bloqueia execução');
} finally {$db->exec('DROP DATABASE `'.$name.'`');}
