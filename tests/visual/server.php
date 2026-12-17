<?php
declare(strict_types=1);
// Ambiente descartável para revisão visual manual; nunca aponta para o banco do usuário.
require __DIR__.'/../../src/bootstrap.php';
use Rtc\Services\{HistoryMigrations,PersistentHistory,JsonImportService,CalculationService};
$dir=ROOT.'/storage/visual-audit';if(!is_dir($dir))mkdir($dir,0700,true);
if(is_file($dir.'/environment.json'))throw new RuntimeException('Encerre a revisão visual anterior antes de iniciar outra.');
$name='rtc_test_'.bin2hex(random_bytes(8));
$cfg=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];
$db=new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4',(string)($cfg['history_db_user']??'root'),(string)($cfg['history_db_password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec('CREATE DATABASE `'.$name.'` CHARACTER SET utf8mb4');$process=null;
try{
 $db->exec('USE `'.$name.'`');HistoryMigrations::apply($db);$history=new PersistentHistory($db);
 $doc=(new JsonImportService())->import(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));
 $doc['operation']['incidenceConfirmed']=true;$doc['issuer']['xNome']='EMITENTE FICTICIO PARA AVALIACAO VISUAL';$doc['issuer']['CNPJ']='00000000000191';
 foreach($doc['items'] as &$item)$item['classificationState']='confirmada';unset($item);
 for($i=1;$i<=12;$i++){$doc['operation']['number']=(string)(9000+$i);$doc['operation']['issueDate']='2026-12-11T10:00:00-03:00';$doc['operation']['accessKey']=str_pad((string)($i<=2?1:$i),44,'0',STR_PAD_LEFT);if($i===2)$doc['operation']['number']='9001';$result=(new CalculationService())->calculate($doc);if(!$result['totals']['complete'])throw new RuntimeException('Motor não confirmou fixture visual.');$history->save($result);}
 $socket=stream_socket_server('tcp://127.0.0.1:0',$errno,$error);if(!$socket)throw new RuntimeException($error);$address=stream_socket_get_name($socket,false);fclose($socket);
 $env=getenv();$env['RTC_TEST_HISTORY_DATABASE']=$name;
 $process=proc_open([PHP_BINARY,'-S',$address,'-t',ROOT,ROOT.'/tests/server-router.php'],[['pipe','r'],['file',$dir.'/server.log','a'],['file',$dir.'/server.log','a']],$pipes,ROOT,$env,['create_no_window'=>true]);if(!is_resource($process))throw new RuntimeException('Servidor indisponível.');fclose($pipes[0]);
 if(is_file($dir.'/stop'))unlink($dir.'/stop');file_put_contents($dir.'/environment.json',json_encode(['url'=>'http://'.$address.'/','database'=>$name,'fixtures'=>12,'pid'=>getmypid()]));echo "Ambiente isolado: http://$address/\n";
 $deadline=time()+7200;while(time()<$deadline&&!is_file($dir.'/stop')){if(!proc_get_status($process)['running'])throw new RuntimeException('Servidor encerrou.');usleep(200000);}
}finally{if(is_resource($process)){proc_terminate($process);proc_close($process);}if(is_file($dir.'/environment.json'))unlink($dir.'/environment.json');$db->exec('DROP DATABASE `'.$name.'`');echo "Banco descartável removido.\n";}
