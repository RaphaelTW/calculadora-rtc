<?php
require __DIR__.'/../src/bootstrap.php';
if(!getenv('RTC_TEST_BASE_URL'))throw new RuntimeException('Execute tests/persistent-http.php para isolar o banco de histórico.');
use Rtc\Helpers\Json;
$count=0;$cookie=tempnam(sys_get_temp_dir(),'rtc-test-');$csrf='';$base=getenv('RTC_TEST_BASE_URL')?:'http://localhost/'.rawurlencode(basename(realpath(ROOT))).'/';
function req(string $url,?array $data=null,?string $token=null,?CURLFile $upload=null):array{global $cookie,$base;$c=curl_init($base.$url);curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>45]);if($upload)curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>['file'=>$upload],CURLOPT_HTTPHEADER=>['X-CSRF-Token: '.($token??'')]]);elseif($data!==null)curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>Json::encode($data),CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-CSRF-Token: '.($token??'')]]);$body=curl_exec($c);$status=curl_getinfo($c,CURLINFO_RESPONSE_CODE);if($body===false)throw new RuntimeException(curl_error($c));curl_close($c);return [$status,$body];}
function ok(bool $b,string $m):void{global $count;if(!$b)throw new RuntimeException($m);$count++;echo "OK $m\n";}
try{
 [$s,$pageHtml]=req('');ok($s===200&&str_contains($pageHtml,'id="nfse-base-panel"')&&str_contains($pageHtml,'assets/js/guided.js?v='),'Página PHP completa renderiza e inclui scripts dos formulários/base NFS-e');
 [$s,$b]=req('api/index.php?action=init');$csrf=Json::decode($b)['csrf'];ok($s===200,'Inicialização HTTP no Apache');
 $initialDate=Json::decode($b)['document']['operation']['factDate'];$now=new DateTimeImmutable('now',new DateTimeZone('America/Sao_Paulo'));
 ok(abs((new DateTimeImmutable($initialDate))->getTimestamp()-$now->getTimestamp())<=10&&(new DateTimeImmutable($initialDate))->format('P')===$now->format('P'),'Nova simulação inicia com data/hora atual e fuso de São Paulo');
 [$s,$b]=req('api/index.php?action=init');ok(Json::decode($b)['document']['operation']['factDate']===$initialDate,'Reabrir sessão mantém o fato gerador sem avançar o relógio');
 ok(req('api/index.php?action=clear',[],null)[0]===403,'CSRF ausente bloqueado');
 foreach(['config/config.example.php','storage/','logs/http.jsonl','src/bootstrap.php','docs/openapi/api.json','tests/resultado-integracao.json','.gitignore','.git/config','tools/official/regular/api-regime-geral.jar'] as $p)ok(req($p)[0]===403,'Diretório/arquivo interno protegido: '.$p);
 ok(req('api/index.php?action=save-settings',['regular_url'=>'https://example.com/api'],$csrf)[0]===422,'Destino remoto bloqueado contra SSRF e vazamento');
 ok(req('api/index.php?action=save-settings',['regular_url'=>'http://localhost@evil.example/api'],$csrf)[0]===422,'Userinfo/host adulterado bloqueado');
 $settings=Rtc\Services\Settings::get();ok(req('api/index.php?action=save-settings',$settings,$csrf)[0]===200,'Salvar configuração válida');ok(req('api/index.php?action=save-settings',$settings,$csrf)[0]===200,'Substituir configuração de forma atômica no Windows');
 $d=Json::decode(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));$d['operation']['incidenceConfirmed']=true;foreach($d['items'] as &$it)$it['classificationState']='confirmada';unset($it);
 [$s,$b]=req('api/index.php?action=import-json',['content'=>Json::encode($d)],$csrf);ok($s===200&&count(Json::decode($b)['document']['items'])===2,'Importação JSON via Fetch/HTTP');
 ok(Json::decode($b)['document']['operation']['factDate']===$d['operation']['factDate'],'Data e fuso do JSON importado não são substituídos pelo horário atual');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d],$csrf);$r=Json::decode($b);ok($s===200&&$r['totals']['complete'],'Cálculo REAL via Apache e sessão');
 $beforeServiceImport=Json::decode(req('api/index.php?action=init')[1]);
 [$nfseStatus,$nfseBody]=req('api/index.php?action=import-xml',['content'=>'<NFSe xmlns="http://www.sped.fazenda.gov.br/nfse" versao="1.00"><infNFSe/></NFSe>'],$csrf);
 ok($nfseStatus===422&&str_contains(Json::decode($nfseBody)['error'],'DPS'),'HTTP identifica NFS-e incompleta com erro de entrada claro');
 $afterServiceImport=Json::decode(req('api/index.php?action=init')[1]);ok($afterServiceImport['document']===$beforeServiceImport['document']&&$afterServiceImport['calculation']===$beforeServiceImport['calculation'],'Rejeição de NFS-e incompleta preserva documento e cálculo atuais');
 foreach(['xml','json','csv','groups','payload','response','trace'] as $fmt){[$s,$body]=req('api/index.php?action=export',['document'=>$d,'format'=>$fmt],$csrf);ok($s===200&&strlen($body)>10,'Exportação HTTP '.$fmt);if($fmt==='json')$export=$body;}
 [$s,$b]=req('api/index.php?action=import-json',['content'=>$export],$csrf);if($s!==200)echo "IMPORT ERROR $s $b\n";ok($s===200,'Reimportação de exportação HTTP');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d],$csrf);$d['items'][0]['base']='300.00';
 ok(req('api/index.php?action=export',['document'=>$d,'format'=>'response'],$csrf)[0]===503,'Editar base invalida resultado antigo no servidor');
 $d['operation']['factDate']='2026-02-31T00:00:00-03:00';ok(req('api/index.php?action=calculate',['document'=>$d],$csrf)[0]===422,'Data impossível bloqueada');
 $d['operation']['factDate']='now';ok(req('api/index.php?action=calculate',['document'=>$d],$csrf)[0]===422,'Datas relativas não aceitas');
 [$s,$b]=req('api/index.php?action=import-xml',['content'=>file_get_contents(ROOT.'/samples/exemplo-nfe.xml')],$csrf);ok($s===200,'Importação XML via HTTP');
 $imp=Json::decode($b)['document'];ok(!isset($imp['items'][0]['base'])&&isset($imp['items'][1]['base']),'Valores ausentes mantidos pendentes no fluxo HTTP');
 ok($imp['sourceTotals']['ICMSTot']['vProd']==='249.90'&&$imp['sourceTotals']['ICMSTot']['vNF']==='254.90','Apache entrega totais originais de produtos e nota como strings distintas');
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
 [$s,$b]=req('api/index.php?action=catalog',['regime'=>'regular','path'=>'/calculadora/dados-abertos/ufs','parameters'=>[]],$csrf);$ufs=array_values(array_filter(Json::decode($b)['data'],fn($uf)=>$uf['sigla']!=='EX'));
 ok($s===200&&count($ufs)===27&&count(array_unique(array_column($ufs,'sigla')))===27,'Catálogo REAL fornece as 27 UFs');
 foreach(['SP'=>'3554102','RS'=>'4314902','DF'=>'5300108'] as $uf=>$code){
  [$s,$b]=req('api/index.php?action=catalog',['regime'=>'regular','path'=>'/calculadora/dados-abertos/ufs/municipios','parameters'=>['siglaUf'=>$uf]],$csrf);
  ok($s===200&&in_array($code,array_column(Json::decode($b)['data'],'codigo'),true),'Catálogo REAL de municípios por UF: '.$uf);
 }
 $d['operation']['factDate']='2026-01-01T09:50:05-03:00';req('api/index.php?action=import-json',['content'=>Json::encode($d)],$csrf);
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d,'item'=>'1'],$csrf);$first=Json::decode($b);
 ok($s===200&&!$first['totals']['complete']&&(int)$first['totals']['items']===2,'HTTP cálculo individual mantém o escopo da operação');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d,'item'=>'2'],$csrf);$both=Json::decode($b);
 ok($s===200&&$both['totals']['complete']&&(int)$both['totals']['calculated']===2&&$both['document']['items'][0]['values']===$first['document']['items'][0]['values'],'HTTP segundo play preserva cálculo do primeiro item');
 [$s,$b]=req('api/index.php?action=init');ok(Json::decode($b)['calculation']['totals']['complete'],'Resultados individuais permanecem após recarregar a sessão');
 [$s,$b]=req('api/index.php?action=export',['document'=>$d,'format'=>'response'],$csrf);ok($s===200&&count(Json::decode($b)['executions'])===2,'Exportação mantém respostas originais das duas execuções');
 [$s,$b]=req('api/index.php?action=export',['document'=>$d,'format'=>'groups'],$csrf);ok($s===503&&str_contains($b,'Calcular todos'),'Consolidação individual não libera XML como lote oficial');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d],$csrf);ok($s===200&&empty(Json::decode($b)['combinedIndividualResults']),'Calcular todos substitui os individuais por resposta oficial de lote');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$d,'item'=>'1'],$csrf);ok($s===200&&Json::decode($b)['totals']['complete'],'Play após cálculo de lote também preserva o outro item');
 [$s,$b]=req('api/index.php?action=history');$historyIds=array_column(Json::decode($b),'id');
 [$s,$b]=req('api/index.php?action=init');$activeBeforeDelete=Json::decode($b);
 ok(count($historyIds)>=3,'Histórico real contém registros para selecionar exclusão parcial');
 ok(req('api/index.php?action=history-delete',['ids'=>[$historyIds[0]]],null)[0]===403,'Exclusão em lote exige CSRF');
 foreach([[], 'todos', [123], ['id-invalido'], array_fill(0,21,$historyIds[0])] as $invalidIds)ok(req('api/index.php?action=history-delete',['ids'=>$invalidIds],$csrf)[0]===422,'Seleção de histórico vazia, malformada ou excessiva rejeitada');
 do{$unknownId=bin2hex(random_bytes(8));}while(in_array($unknownId,$historyIds,true));
 ok(req('api/index.php?action=history-delete',['ids'=>[$historyIds[0],$unknownId]],$csrf)[0]===422,'Lote com registro inexistente rejeitado antes da exclusão');
 [$s,$b]=req('api/index.php?action=history');ok(array_column(Json::decode($b),'id')===$historyIds,'Falha no lote preserva todos os registros');
 $primaryCookie=$cookie;$otherCookie=tempnam(sys_get_temp_dir(),'rtc-test-other-');
 try{$cookie=$otherCookie;[$s,$b]=req('api/index.php?action=init');$otherCsrf=Json::decode($b)['csrf'];ok(req('api/index.php?action=history-delete',['ids'=>[$historyIds[0]]],$otherCsrf)[0]===422,'Outra sessão não pode excluir registros desta sessão');}finally{$cookie=$primaryCookie;unlink($otherCookie);}
 [$s,$b]=req('api/index.php?action=history-delete',['ids'=>[$historyIds[0],$historyIds[2],$historyIds[0]]],$csrf);$deleted=Json::decode($b);
 ok($s===200&&(int)$deleted['deleted']===2,'Lote exclui somente dois IDs distintos selecionados');
 [$s,$b]=req('api/index.php?action=history');$remainingIds=array_column(Json::decode($b),'id');
 ok(count($remainingIds)===count($historyIds)-2&&in_array($historyIds[1],$remainingIds,true)&&!in_array($historyIds[0],$remainingIds,true)&&!in_array($historyIds[2],$remainingIds,true),'Registros não selecionados permanecem no histórico');
 [$s,$b]=req('api/index.php?action=history-delete',['id'=>$remainingIds[0]],$csrf);ok($s===200&&(int)Json::decode($b)['deleted']===1,'Exclusão individual permanece compatível');
 [$s,$b]=req('api/index.php?action=history');$remainingIds=array_column(Json::decode($b),'id');
 [$s,$b]=req('api/index.php?action=history-delete',['ids'=>$remainingIds],$csrf);ok($s===200&&(int)Json::decode($b)['remaining']===0,'Selecionar todos exclui a lista inteira em um lote');
 [$s,$b]=req('api/index.php?action=history');ok($s===200&&Json::decode($b)===[],'Histórico vazio após exclusão dos selecionados');
 [$s,$b]=req('api/index.php?action=init');$activeAfterDelete=Json::decode($b);
 ok($activeAfterDelete['document']===$activeBeforeDelete['document']&&$activeAfterDelete['calculation']===$activeBeforeDelete['calculation'],'Exclusão do histórico preserva documento e cálculo ativos');
 $noDate=$d;unset($noDate['operation']['factDate']);[$s,$b]=req('api/index.php?action=import-json',['content'=>Json::encode($noDate)],$csrf);
 ok($s===200&&Json::decode($b)['document']['operation']['factDate']==='','Importação sem data continua pendente, sem data atual presumida');
 [$s,$b]=req('api/index.php?action=clear',[],$csrf);$cleared=Json::decode($b)['document'];
 ok($s===200&&$cleared['items']===[]&&abs((new DateTimeImmutable($cleared['operation']['factDate']))->getTimestamp()-time())<=10,'Limpar simulação cria novo contexto com data/hora atual');
 [$s,$b]=req('api/index.php?action=import-xml',null,$csrf,new CURLFile(ROOT.'/samples/exemplo-nfse.xml','application/xml','servico.xml'));$service=Json::decode($b)['document'];
 ok($s===200&&$service['operation']['model']==='91'&&$service['items'][0]['nbs']==='115013000','HTTP multipart importa NFS-e nacional como serviço, preservando NBS');
 [$s,$b]=req('api/index.php?action=validate',['document'=>$service],$csrf);$validation=Json::decode($b);
 ok($s===200&&$validation['xsd']['schema']==='NFS-e nacional v1.01'&&!$validation['xsd']['valid']&&count($validation['issues'])>0,'Apache valida original no XSD NFS-e e mantém pendências explícitas');
 $service['operation']=array_replace($service['operation'],['incidenceUf'=>'SP','incidenceMunicipality'=>'3554102','incidenceConfirmed'=>true,'nfseContextConfirmed'=>true]);$service['items'][0]['classificationState']='confirmada';
 $incompatible=$service;$incompatible['items'][0]['cClassTrib']='999999';
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$incompatible],$csrf);
 ok($s===422&&str_contains(Json::decode($b)['error'],'não validou'),'HTTP recusa combinação NFS-e incompatível, sem imposto inventado');
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$service],$csrf);$serviceResult=Json::decode($b);
 ok($s===200&&$serviceResult['totals']['complete']&&$serviceResult['payload']['tpDoc']==='91'&&$serviceResult['nfseValidation']['items'][0]['response']['valido'],'HTTP calcula NFS-e 91 no motor REAL após confirmações e validação de códigos');
 ok($serviceResult['document']['items'][0]['cTribNac']==='010701'&&$serviceResult['nfseValidation']['items'][0]['scope']==='subitem-lc116'&&count($serviceResult['nfseValidation']['items'][0]['attempts'])===2&&count($serviceResult['warnings'])>0,'HTTP mantém código completo e evidencia consulta ao subitem com ambas as respostas oficiais');
 foreach(['json','xml','csv','payload','response','trace'] as $format){[$s,$b]=req('api/index.php?action=export',['document'=>$service,'format'=>$format],$csrf);ok($s===200&&strlen($b)>10,'Exportação NFS-e HTTP '.$format);if($format==='csv')ok(str_contains($b,'NBS')&&str_contains($b,'115013000'),'CSV NFS-e contém NBS do serviço em vez de coluna NCM vazia');if($format==='trace')ok(isset(Json::decode($b)['nfseValidation']),'Memória HTTP inclui validação oficial de NBS/indicador');}
 foreach(['groups','draft'] as $format){[$s,$b]=req('api/index.php?action=export',['document'=>$service,'format'=>$format],$csrf);ok($s===503&&str_contains(Json::decode($b)['error'],'NFS-e'),'XML fiscal NFS-e bloqueado via HTTP: '.$format);}
 [$s,$b]=req('api/index.php?action=history');ok(array_slice(Json::decode($b),-1)[0]['model']==='91','Histórico identifica NFS-e sem rotular como NF-e');
 [$s,$b]=req('api/index.php?action=import-xml',['content'=>file_get_contents(ROOT.'/samples/exemplo-nfe.xml')],$csrf);ok($s===200&&Json::decode($b)['document']['operation']['model']==='55','Voltar de NFS-e para NF-e modelo 55 funciona na mesma sessão');
 [$s,$b]=req('api/index.php?action=import-xml',null,$csrf,new CURLFile(ROOT.'/samples/exemplo-cte.xml','application/xml','cte.xml'));$cte=Json::decode($b)['document'];ok($s===200&&$cte['operation']['model']==='57','HTTP importa CT-e multipart como documento 57');
 [$s,$b]=req('api/index.php?action=validate',['document'=>$cte],$csrf);ok($s===200&&str_contains(Json::decode($b)['xsd']['schema'],'CT-e')&&count(Json::decode($b)['issues'])>0,'CT-e usa XSD próprio e exige confirmações');
 $cte['operation']=array_replace($cte['operation'],['cteContextConfirmed'=>true,'incidenceConfirmed'=>true,'incidenceUf'=>'SP','incidenceMunicipality'=>'3550308']);$cte['items'][0]['classificationState']='confirmada';
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$cte],$csrf);ok($s===200&&Json::decode($b)['totals']['complete']&&Json::decode($b)['payload']['tpDoc']==='57','HTTP calcula CT-e no motor REAL com tipo 57');
 foreach(['json','csv','xml','payload','response','trace'] as $format)ok(req('api/index.php?action=export',['document'=>$cte,'format'=>$format],$csrf)[0]===200,'Exportação de simulação CT-e: '.$format);
 foreach(['groups','draft'] as $format){[$s,$b]=req('api/index.php?action=export',['document'=>$cte,'format'=>$format],$csrf);ok($s===503&&str_contains(Json::decode($b)['error'],'CT-e'),'Exportação fiscal CT-e bloqueada: '.$format);}
 [$s,$b]=req('api/index.php?action=import-xml',['content'=>file_get_contents(ROOT.'/samples/exemplo-nfe.xml')],$csrf);ok($s===200&&Json::decode($b)['document']['operation']['model']==='55','Retorno de CT-e para NF-e preserva importação');
 [$s,$b]=req('api/index.php?action=import-xml',null,$csrf,new CURLFile(ROOT.'/samples/exemplo-nf3e.xml','application/xml','energia.xml'));$energy=Json::decode($b)['document'];ok($s===200&&$energy['operation']['model']==='66','HTTP importa NF3e multipart como documento 66');
 [$s,$b]=req('api/index.php?action=validate',['document'=>$energy],$csrf);ok($s===200&&Json::decode($b)['xsd']['valid']&&str_contains(Json::decode($b)['xsd']['schema'],'NF3e'),'HTTP valida fixture NF3e no XSD oficial específico');
 $energy['operation']=array_replace($energy['operation'],['nf3eContextConfirmed'=>true,'incidenceConfirmed'=>true,'incidenceUf'=>'SP','incidenceMunicipality'=>'3550308']);$energy['items'][0]['classificationState']='confirmada';
 [$s,$b]=req('api/index.php?action=calculate',['document'=>$energy],$csrf);$energyResult=Json::decode($b);ok($s===200&&$energyResult['totals']['complete']&&$energyResult['payload']['tpDoc']==='66','HTTP calcula NF3e no motor REAL com tipo 66');
 $beforeBadEnergy=Json::decode(req('api/index.php?action=init')[1]);
 [$s,$b]=req('api/index.php?action=import-xml',['content'=>'<NF3e xmlns="http://www.portalfiscal.inf.br/nf3e"><infNF3e versao="1.00"><ide><mod>66</mod><finNF3e>1</finNF3e></ide><det nItem="1"><prod><vItem>200.00</vItem></prod></det></infNF3e></NF3e>'],$csrf);ok($s===422&&str_contains(Json::decode($b)['error'],'NFdet'),'XML NF3e simplificado fora do leiaute tem erro específico');
 $afterBadEnergy=Json::decode(req('api/index.php?action=init')[1]);ok($afterBadEnergy['document']===$beforeBadEnergy['document']&&$afterBadEnergy['calculation']===$beforeBadEnergy['calculation'],'Rejeição NF3e malformada preserva cálculo e documento anteriores');
 $badEnergy=$energy;$badEnergy['operation']['regime']='simples';ok(req('api/index.php?action=calculate',['document'=>$badEnergy],$csrf)[0]===422,'HTTP bloqueia NF3e Simples conforme motor VSN-015');
 foreach(['json','csv','xml','payload','response','trace'] as $format)ok(req('api/index.php?action=export',['document'=>$energy,'format'=>$format],$csrf)[0]===200,'Exportação de simulação NF3e: '.$format);
 foreach(['groups','draft'] as $format){[$s,$b]=req('api/index.php?action=export',['document'=>$energy,'format'=>$format],$csrf);ok($s===503&&str_contains(Json::decode($b)['error'],'NF3e'),'Exportação fiscal NF3e bloqueada: '.$format);}
 [$s,$b]=req('api/index.php?action=import-xml',['content'=>file_get_contents(ROOT.'/samples/exemplo-nfse.xml')],$csrf);ok($s===200&&Json::decode($b)['document']['operation']['model']==='91','Retorno de NF3e para NFS-e mantém importação');
 echo "$count testes HTTP passaram.\n";
}finally{unlink($cookie);}
