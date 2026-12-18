<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\{XmlImportService,JsonImportService,CalculationService,Document,XmlExportService,XmlValidationService};
use Rtc\Helpers\Json;
use Rtc\Api\RtcClient;
$count=0;
function ok(bool $b,string $m):void{global $count;if(!$b)throw new RuntimeException($m);$count++;echo "OK $m\n";}
function rejects(callable $f,string $m):void{try{$f();}catch(Throwable){ok(true,$m);return;}throw new RuntimeException($m);}
$xml=file_get_contents(ROOT.'/samples/exemplo-cte.xml');$service=new XmlImportService();$d=$service->import($xml);
ok($d['operation']['model']==='57'&&count($d['items'])===1,'CT-e 4.00 reconhecido como prestação agregada');
ok($d['items'][0]['base']==='94.68'&&$d['items'][0]['productValue']==='107.59'&&!isset($d['items'][0]['quantity'],$d['items'][0]['ncm']),'Carga, ICMS e valor recebido não substituem base/valor da prestação');
ok($d['recipient']['xNome']==='TOMADOR FICTICIO'&&$d['recipient']['enderDest']['cMun']==='3550308','Tomador 1 é expedidor, sem confundir com destinatário');
ok(Document::destinationAddress($d)['cMun']==='3548500','Origem Destinatário usa o grupo dest do CT-e sem copiar o endereço do tomador');
$legacy=$d;unset($legacy['operation']['destinationAddress']);ok(Document::destinationAddress($legacy)===[],'CT-e importado antes da mudança nunca oferece tomador diferente como destinatário');
ok(!$d['operation']['cteContextConfirmed']&&!$d['operation']['incidenceConfirmed']&&$d['operation']['incidenceMunicipality']==='','Percurso e endereço não presumem incidência');
ok($d['sourceTotals']['CTe']['vTotDFe']==='107.59'&&$d['sourceTotals']['CTe']['vPrest']['vRec']==='100.00','Totais nativos e valor recebido preservados separadamente');
$proc='<cteProc xmlns="http://www.portalfiscal.inf.br/cte" versao="4.00">'.preg_replace('/<\?xml.*?\?>|<!--.*?-->/s','',$xml).'</cteProc>';
ok($service->import($proc)['items']===$d['items'],'CTe e cteProc produzem a mesma prestação');
$dom=XmlImportService::parse($xml);$inf=$dom->getElementsByTagNameNS('http://www.portalfiscal.inf.br/cte','infCte')->item(0);$tree=XmlImportService::tree($inf);$tree['@attributes']=['versao'=>'4.00','Id'=>'CTeEXEMPLO'];
ok((new JsonImportService())->import(Json::encode(['CTe'=>['infCte'=>$tree]]))['items']===$d['items'],'JSON CTe.infCte conhecido mapeia base e serviço');
ok((new JsonImportService())->import(Json::encode(Document::export($d)))===Document::normalize($d),'JSON próprio CT-e reimportável sem float');
rejects(fn()=>$service->import(str_replace('<mod>57</mod>','<mod>67</mod>',$xml)),'CT-e OS não é aceito como CT-e 57');
rejects(fn()=>$service->import(str_replace('versao="4.00"','versao="3.00"',$xml)),'Versão não implementada bloqueada');
rejects(fn()=>$service->import(str_replace('http://www.portalfiscal.inf.br/cte','urn:falso',$xml)),'Namespace falso bloqueado');
rejects(fn()=>$service->import(str_replace('<vBC>94.68</vBC>','<vBC>94.68</vBC><vBC>1.00</vBC>',$xml)),'Base duplicada bloqueada');
rejects(fn()=>$service->import(str_replace('</toma3>','</toma3><toma4><toma>4</toma></toma4>',$xml)),'Tomadores ambíguos bloqueados');
rejects(fn()=>$service->import('<!DOCTYPE CTe [<!ENTITY a SYSTEM "file:///C:/Windows/win.ini">]>'.$xml),'DTD/XXE bloqueado antes de identificar CT-e');
$missing=$service->import(str_replace('<vBC>94.68</vBC>','',$xml));ok($missing['items'][0]['base']===null&&count(CalculationService::issues($missing))>0,'Base IBS/CBS ausente não vira base ICMS');
$d['operation']=array_replace($d['operation'],['cteContextConfirmed'=>true,'incidenceConfirmed'=>true,'incidenceUf'=>'SP','incidenceMunicipality'=>'3550308']);$d['items'][0]['classificationState']='confirmada';$svc=new CalculationService();$r=$svc->calculate($d);$c=new RtcClient('regular');
ok($r['totals']['complete']&&$r['payload']['tpDoc']===57,'Integração REAL Regular CT-e com tipo 57');
ok($r['response']===$c->request('POST','/calculadora/observabilidade/regime-geral',$r['payload']),'Resposta Regular idêntica à chamada direta do mesmo payload');
ok($r['document']['items'][0]['values']['cbs']==='0.85'&&$r['document']['items'][0]['values']['ibs']==='0.09'&&bccomp($r['totals']['ibsCbs'],'0.94',16)===0,'CBS e IBS oficiais retornados, comparação decimal exata');
$bad=$d;$bad['items'][0]['baseMode']='components';ok(count(CalculationService::issues($bad))>0,'Componentes exclusivos de NF-e bloqueados no CT-e');
$bad=$d;$bad['items'][]=array_replace($bad['items'][0],['number'=>'2']);rejects(fn()=>Document::normalize($bad),'Prestação não se divide em carga ou documentos referenciados');
$sn=$d;$sn['operation']=array_replace($sn['operation'],['regime'=>'simples','factDate'=>'2027-03-15','crt'=>'1']);ok(count(CalculationService::issues($sn))>0,'Simples exige nova base específica');
$spec=Json::decode(file_get_contents(ROOT.'/docs/openapi/local-simples.json'));$rates=[];
foreach($spec['paths']['/calculadora/observabilidade/simples-nacional/nao-assistido']['post']['requestBody']['content']['application/json']['examples'] as $example)foreach($example['value']['aliquotasEfetivas']??[] as $key=>$value)if(!isset($rates[$key]))$rates[$key]=$value;
// Alíquotas EXEMPLO exclusivamente na fixture, sem valores padrão de produção.
$sn['operation']['apiExtra']['aliquotasEfetivas']=$rates;$sn['items'][0]=array_replace($sn['items'][0],['baseKind'=>'simples','base'=>'10000.00','activity'=>'05','selectiveValue'=>'0.00']);$sr=$svc->calculate($sn);$sc=new RtcClient('simples');
ok($sr['totals']['complete']&&$sr['payload']['tpDoc']==='57'&&$sr['response']===$sc->request('POST','/calculadora/observabilidade/simples-nacional/nao-assistido',$sr['payload']),'Integração REAL Simples 57 com receita e alíquotas EXEMPLO explícitas coincide com chamada direta');
ok(!(new XmlValidationService())->validate($xml)['valid'],'Fixture incompleta rejeitada pelo XSD oficial CT-e');
foreach(['groups','draft'] as $format)rejects(fn()=>$format==='groups'?(new XmlExportService())->groups($r):(new XmlExportService())->draft($xml,$r),'XML fiscal CT-e ainda não homologado: '.$format);
echo "$count verificações CT-e passaram. Integrações reais com fixtures sintéticas identificadas.\n";
