<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Helpers\Json;
$count=0;$cookie=tempnam(sys_get_temp_dir(),'rtc-test-');$csrf='';$base=getenv('RTC_TEST_BASE_URL')?:'http://localhost/'.rawurlencode(basename(realpath(ROOT))).'/';
function req(string $url,?array $data=null,?string $token=null,?CURLFile $upload=null):array{global $cookie,$base;$c=curl_init($base.$url);curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>45]);if($upload)curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>['file'=>$upload],CURLOPT_HTTPHEADER=>['X-CSRF-Token: '.($token??'')]]);elseif($data!==null)curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>Json::encode($data),CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-CSRF-Token: '.($token??'')]]);$body=curl_exec($c);$status=curl_getinfo($c,CURLINFO_RESPONSE_CODE);if($body===false)throw new RuntimeException(curl_error($c));curl_close($c);return [$status,$body];}
function ok(bool $b,string $m):void{global $count;if(!$b)throw new RuntimeException($m);$count++;echo "OK $m\n";}
try{
 [$s,$b]=req('api/index.php?action=init');$csrf=Json::decode($b)['csrf'];ok($s===200,'Inicialização HTTP no Apache');
 ok(req('api/index.php?action=clear',[],null)[0]===403,'CSRF ausente bloqueado');
 foreach(['config/config.example.php','storage/','logs/http.jsonl','src/bootstrap.php','docs/openapi/api.json','tests/resultado-integracao.json','.gitignore','.git/config','tools/official/regular/api-regime-geral.jar'] as $p)ok(req($p)[0]===403,'Diretório/arquivo interno protegido: '.$p);
 ok(req('api/index.php?action=save-settings',['regular_url'=>'https://example.com/api'],$csrf)[0]===422,'Destino remoto bloqueado contra SSRF e vazamento');
 ok(req('api/index.php?action=save-settings',['regular_url'=>'http://localhost@evil.example/api'],$csrf)[0]===422,'Userinfo/host adulterado bloqueado');
 $settings=Rtc\Services\Settings::get();ok(req('api/index.php?action=save-settings',$settings,$csrf)[0]===200,'Salvar configuração válida');ok(req('api/index.php?action=save-settings',$settings,$csrf)[0]===200,'Substituir configuração de forma atômica no Windows');
 $d=Json::decode(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));$d['operation']['incidenceConfirmed']=true;foreach($d['items'] as &$it)$it['classificationState']='confirmada';unset($it);
 [$s,$b]=req('api/index.php?action=import-json',['content'=>Json::encode($d)],$csrf);ok($s===200&&count(Json::decode($b)['document']['items'])===2,'Importação JSON via Fetch/HTTP');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d],$csrf);$r=Json::decode($b);ok($s===200&&$r['totals']['complete'],'Cálculo REAL via Apache e sessão');
 foreach(['xml','json','csv','groups','payload','response','trace'] as $fmt){[$s,$body]=req('api/index.php?action=export',['document'=>$d,'format'=>$fmt],$csrf);ok($s===200&&strlen($body)>10,'Exportação HTTP '.$fmt);if($fmt==='json')$export=$body;}
 [$s,$b]=req('api/index.php?action=import-json',['content'=>$export],$csrf);if($s!==200)echo "IMPORT ERROR $s $b\n";ok($s===200,'Reimportação de exportação HTTP');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d],$csrf);$d['items'][0]['base']='300.00';
 ok(req('api/index.php?action=export',['document'=>$d,'format'=>'response'],$csrf)[0]===503,'Editar base invalida resultado antigo no servidor');
 $d['operation']['factDate']='2026-02-31T00:00:00-03:00';ok(req('api/index.php?action=calculate',['document'=>$d],$csrf)[0]===422,'Data impossível bloqueada');
 $d['operation']['factDate']='now';ok(req('api/index.php?action=calculate',['document'=>$d],$csrf)[0]===422,'Datas relativas não aceitas');
 [$s,$b]=req('api/index.php?action=import-xml',['content'=>file_get_contents(ROOT.'/samples/exemplo-nfe.xml')],$csrf);ok($s===200,'Importação XML via HTTP');
 $imp=Json::decode($b)['document'];ok(!isset($imp['items'][0]['base'])&&isset($imp['items'][1]['base']),'Valores ausentes mantidos pendentes no fluxo HTTP');
 [$s,$b]=req('api/index.php?action=validate',['document'=>$imp,'includeXsd'=>false],$csrf);$review=Json::decode($b);ok($s===200&&$review['xsd']===null&&count($review['issues'])>0,'Pré-cálculo retorna pendências sem disparar XSD ou motor');
 $five=$d;$five['operation']['factDate']='2026-01-01T09:50:05-03:00';$five['operation']['incidenceUf']='';$five['operation']['incidenceMunicipality']='';$five['operation']['incidenceConfirmed']=false;$five['items']=[];
 for($n=1;$n<=5;$n++){$it=$d['items'][0];$it['number']=(string)$n;$it['classificationState']='importada';$five['items'][]=$it;}
 [$s,$b]=req('api/index.php?action=validate',['document'=>$five,'includeXsd'=>false],$csrf);ok($s===200&&count(Json::decode($b)['issues'])===8,'Regressão cinco itens: incidência e cinco confirmações exigidas');
 $five['operation']['incidenceUf']='SP';$five['operation']['incidenceMunicipality']='3513801';$five['operation']['incidenceConfirmed']=true;foreach($five['items'] as &$it)$it['classificationState']='confirmada';unset($it);
 [$s,$b]=req('api/index.php?action=validate',['document'=>$five,'includeXsd'=>false],$csrf);ok($s===200&&Json::decode($b)['issues']===[],'Cinco itens liberados após conferência explícita, sem mudar códigos');
 $five['items'][1]['classificationState']='importada';[$s,$b]=req('api/index.php?action=validate',['document'=>$five,'includeXsd'=>false,'item'=>'1'],$csrf);ok($s===200&&Json::decode($b)['issues']===[],'Revisão de cálculo individual considera somente o item solicitado');
 ok(req('api/index.php?action=import-xml',null,$csrf,new CURLFile(ROOT.'/samples/exemplo-nfe.xml','application/xml','nota.xml'))[0]===200,'Upload multipart XML real pelo Apache');
 ok(req('api/index.php?action=import-xml',null,$csrf,new CURLFile(ROOT.'/samples/exemplo-nfe.xml','text/plain','nota.txt'))[0]===422,'Extensão de upload indevida rejeitada');
 [$s,$h]=req('api/index.php?action=history');$records=Json::decode($h);ok($s===200&&count($records)>=2,'Histórico mantém recálculos separados');
 [$s,$b]=req('api/index.php?action=history-load',['id'=>$records[0]['id']],$csrf);$histDoc=Json::decode($b)['document'];ok($s===200&&req('api/index.php?action=validate',['document'=>$histDoc],$csrf)[0]===200,'Editar histórico como nova simulação sem origem XML obsoleta');
 [$s,$b]=req('api/index.php?action=catalog',['regime'=>'regular','path'=>'/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/NFE/000001','parameters'=>['data'=>'2026-01-01']],$csrf);ok($s===200&&Json::decode($b)['data']['validoParaSiglaDfeInformado'],'Consulta REAL de cClassTrib contextualizada por NF-e/data');
 echo "$count testes HTTP passaram.\n";
}finally{unlink($cookie);}
