<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
use Rtc\Helpers\Json;
$name='rtc_test_'.bin2hex(random_bytes(8));
if(!preg_match('/^rtc_test_[a-f0-9]{16}$/D',$name))throw new RuntimeException('Nome de banco de teste inválido.');
$cfg=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];
$admin=new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4',(string)($cfg['history_db_user']??'root'),(string)($cfg['history_db_password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$admin->exec('CREATE DATABASE `'.$name.'` CHARACTER SET utf8mb4');$admin->exec('USE `'.$name.'`');
Rtc\Services\HistoryMigrations::apply($admin);
$process=null;$cookie=tempnam(sys_get_temp_dir(),'rtc-hist-');$socket=stream_socket_server('tcp://127.0.0.1:0',$errno,$error);if(!$socket)throw new RuntimeException('Porta temporária indisponível.');$address=stream_socket_get_name($socket,false);fclose($socket);$base='http://'.$address.'/';
function requestHistory(string $action,?array $data=null,?string $csrf=null):array{global $base,$cookie;$ch=curl_init($base.'api/index.php?action='.$action);$opts=[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>45];if($data!==null){$opts[CURLOPT_POST]=true;$opts[CURLOPT_POSTFIELDS]=Json::encode($data);$opts[CURLOPT_HTTPHEADER]=['Content-Type: application/json','X-CSRF-Token: '.($csrf??'')];}curl_setopt_array($ch,$opts);$body=curl_exec($ch);if($body===false)throw new RuntimeException(curl_error($ch));$status=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);return [$status,Json::decode($body)];}
$historyChecks=0;
function checkHistory(bool $b,string $message):void{global $historyChecks;if(!$b)throw new RuntimeException($message);++$historyChecks;echo "OK $message\n";}
try{
    $env=getenv();$env['RTC_TEST_HISTORY_DATABASE']=$name;
    $process=proc_open([PHP_BINARY,'-S',$address,'-t',ROOT,ROOT.'/tests/server-router.php'],[['pipe','r'],['file',ROOT.'/storage/persistent-http-test.log','a'],['file',ROOT.'/storage/persistent-http-test.log','a']],$pipes,ROOT,$env,['create_no_window'=>true]);
    if(!is_resource($process))throw new RuntimeException('Não foi possível iniciar servidor HTTP de teste.');fclose($pipes[0]);
    $started=false;for($i=0;$i<40;$i++){if(!proc_get_status($process)['running'])throw new RuntimeException('Servidor de teste não iniciou na porta reservada.');try{[$status,$init]=requestHistory('init');if($status===200){$started=true;break;}}catch(Throwable){}usleep(100000);}if(!$started)throw new RuntimeException('Servidor HTTP de teste indisponível.');
    $csrf=$init['csrf'];
    $baseOp=['model'=>'91','regime'=>'regular','factDate'=>'2026-12-11T10:00:00-03:00'];$baseValues=array_fill_keys(Rtc\Services\NfseBaseService::fields(2026),'0.00');$baseValues['valorServico']='105.00';$baseValues['descontoIncondicional']='5.00';
    [$status]=requestHistory('nfse-base',['operation'=>$baseOp,'values'=>$baseValues,'confirmed'=>true]);checkHistory($status===403,'Apuração da base exige CSRF');
    [$status,$baseResult]=requestHistory('nfse-base',['operation'=>$baseOp,'values'=>$baseValues,'confirmed'=>true],$csrf);checkHistory($status===200&&isset($baseResult['baseCalculo'],$baseResult['token']),'Base NFS-e real calculada pela rota protegida');
    [$status,$afterBase]=requestHistory('init');checkHistory(Rtc\Services\Document::fingerprint($afterBase['document'])===Rtc\Services\Document::fingerprint($init['document'])&&(int)$admin->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===0,'Prévia não altera documento nem salva histórico');
    $baseDoc=Rtc\Services\Document::blank();$baseDoc['operation']=array_replace($baseDoc['operation'],$baseOp);$baseDoc['items']=[['number'=>'1','base'=>$baseResult['baseCalculo'],'productValue'=>'105.00','discount'=>'5.00','nfse'=>['baseReceiptToken'=>$baseResult['token'],'baseApuracaoOficial'=>['forjado'=>true]]]];
    [$status,$savedBase]=requestHistory('save',['document'=>$baseDoc],$csrf);checkHistory($status===200&&($savedBase['document']['items'][0]['nfse']['baseApuracaoOficial']['payload']['valorServico']??null)==='105.00','Salvar vincula evidência do servidor, sem aceitar rastro forjado');
    $baseDoc['items'][0]['base']='999.00';[$status,$manualBase]=requestHistory('save',['document'=>$baseDoc],$csrf);checkHistory($status===200&&!isset($manualBase['document']['items'][0]['nfse']['baseApuracaoOficial']),'Editar base remove vínculo oficial sem alterar o valor manual');
    $d=Json::decode(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));$d['operation']['accessKey']=str_repeat('1',44);$d['operation']['number']='123';$d['operation']['series']='1';$d['issuer']['CNPJ']='12345678000195';$d['issuer']['xNome']='EMITENTE FICTICIO';$d['operation']['incidenceConfirmed']=true;foreach($d['items'] as &$item)$item['classificationState']='confirmada';unset($item);
    [$status,$result]=requestHistory('calculate',['document'=>$d],$csrf);checkHistory($status===200&&$result['totals']['complete']&&!empty($result['historyId']),'Cálculo real HTTP grava histórico no MySQL isolado');$id=$result['historyId'];
    [$status]=requestHistory('dashboard-summary',[]);checkHistory($status===403,'Resumo exige CSRF');
    [$status,$summary]=requestHistory('dashboard-summary',[],$csrf);checkHistory($status===200&&(int)$summary['total']===1&&(int)$summary['today']===1,'Resumo HTTP consulta histórico isolado');
    [$status,$page]=requestHistory('persistent-history-page',['page'=>1,'search'=>'EMITENTE FICTICIO'],$csrf);checkHistory($status===200&&count($page['records'])===1&&(string)$page['pageSize']==='10','Página HTTP devolve somente registros solicitados com limite dez');
    [$status,$records]=requestHistory('persistent-history');checkHistory($status===200&&count($records)===1&&$records[0]['accessKey']===str_repeat('1',44)&&$records[0]['id']===$id&&$records[0]['issuerName']==='EMITENTE FICTICIO','Lista contém emitente e cálculo persistidos');
    [$status,$details]=requestHistory('persistent-history-details',['id'=>$id],$csrf);checkHistory($status===200&&$details['calculation']['totals']['ibsCbs']===$result['totals']['ibsCbs'],'Detalhe retorna itens e valores reais preservados');
    [$status,$import]=requestHistory('import-json',['content'=>Json::encode($d)],$csrf);checkHistory($status===200&&count($import['historyDuplicates'])===1&&$import['historyDuplicates'][0]['id']===$id,'Reimportação identifica duplicidade sem desativação automática');
    [$status]=requestHistory('persistent-history-disable',['ids'=>[$id]],null);checkHistory($status===403,'Desativação exige CSRF');
    [$status,$disabled]=requestHistory('persistent-history-disable',['ids'=>[$id]],$csrf);checkHistory($status===200&&(int)$disabled['disabled']===1,'Desativação explícita executada');
    [$status,$records]=requestHistory('persistent-history');checkHistory($status===200&&$records===[],'Lista ativa não mostra desativados');
    checkHistory((int)$admin->query('SELECT ativo FROM calculos')->fetchColumn()===0&&(int)$admin->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===1,'Linha desativada permanece no banco de teste');
    [$status]=requestHistory('persistent-history-details',['id'=>$id],$csrf);checkHistory($status===422,'Detalhes desativados não acessíveis por rota ativa');
    $testEnv=getenv();$testEnv['RTC_TEST_BASE_URL']=$base;
    $regression=proc_open([PHP_BINARY,ROOT.'/tests/http.php'],[['pipe','r'],['file',ROOT.'/storage/persistent-http-regression.log','w'],['file',ROOT.'/storage/persistent-http-regression-error.log','w']],$regressionPipes,ROOT,$testEnv,['create_no_window'=>true]);
    if(!is_resource($regression))throw new RuntimeException('Não foi possível iniciar regressão HTTP.');fclose($regressionPipes[0]);$exit=proc_close($regression);
    checkHistory($exit===0,'Regressão HTTP completa executada no banco isolado');
    echo "$historyChecks verificações HTTP de histórico em banco isolado passaram; regressão HTTP completa aprovada.\n";
}finally{
    if(is_resource($process)){proc_terminate($process);proc_close($process);}
    if(is_file($cookie))unlink($cookie);
    // Only the freshly generated and verified disposable test database is dropped.
    $admin->exec('DROP DATABASE `'.$name.'`');
}
