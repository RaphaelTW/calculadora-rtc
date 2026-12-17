<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\{XmlImportService,JsonImportService,Document,CalculationService,XmlValidationService,XmlExportService};
use Rtc\Helpers\Json;
use Rtc\Api\RtcClient;
$count=0;
function check(bool $value,string $message):void{global $count;if(!$value)throw new RuntimeException($message);$count++;echo "OK $message\n";}
function rejects(callable $fn,string $message):void{try{$fn();}catch(Throwable){check(true,$message);return;}throw new RuntimeException($message);}
$xml=file_get_contents(ROOT.'/samples/exemplo-cte-simplificado.xml');$import=new XmlImportService();$d=$import->import($xml);
check($d['operation']['model']==='97'&&$d['operation']['fiscalModel']==='57'&&count($d['items'])===2,'Tipo 97 do motor separado do modelo fiscal 57; um item por det');
check(array_column($d['items'],'base')===['100.00','200.00']&&array_column($d['items'],'productValue')===['120.00','230.00'],'Bases e valores próprios sem float nem rateio');
check($d['items'][1]['cteSimplified']['route']['xMunFim']==='SANTOS'&&!isset($d['items'][0]['ncm'],$d['items'][0]['quantity']),'Percursos e referências preservados sem inventar itens de carga');
check($d['recipient']['xNome']==='TOMADOR FICTICIO'&&$d['recipient']['enderDest']['cMun']==='3550308','Tomador próprio mapeado para conferência');
check(!$d['operation']['incidenceConfirmed']&&!$d['operation']['cteContextConfirmed']&&$d['operation']['incidenceMunicipality']==='','Endereços e percursos não presumem incidência ou confirmação');
check($d['sourceTotals']['CTeSimplificado']['total']['vTPrest']==='350.00'&&$d['sourceTotals']['CTeSimplificado']['total']['vTotDFe']==='353.00','Totais originais distintos preservados');
$validator=new XmlValidationService();check($validator->validate($xml)['valid'],'Fixture sintética estruturalmente válida no XSD oficial, sem assinatura autêntica');
$body=preg_replace('/<\?xml.*?\?>|<!--.*?-->/s','',$xml);
$proc='<cteSimpProc xmlns="'.Rtc\Services\CteImportService::NS.'" versao="4.00">'.$body.'<protCTe versao="4.00"><infProt><tpAmb>2</tpAmb><verAplic>TESTE</verAplic><chCTe>35261200000000000191570010000001231123456780</chCTe><dhRecbto>2026-12-11T10:01:00-03:00</dhRecbto><nProt>135260000000001</nProt><digVal>AAAAAAAAAAAAAAAAAAAAAAAAAAA=</digVal><cStat>100</cStat><xMotivo>PROTOCOLO FICTICIO SEM VALIDADE</xMotivo></infProt></protCTe></cteSimpProc>';
check($import->import($proc)['items']===$d['items'],'Envelope cteSimpProc preserva todas as prestações');
check($validator->validate($proc)['valid'],'Envelope sintético validado pelo procCTeSimp oficial');
check($import->import(str_replace('<tpCTe>5</tpCTe>','<tpCTe>6</tpCTe>',$xml))['operation']['model']==='97','Substituição tpCTe 6 mantém tipo Simplificado');
$dom=XmlImportService::parse($xml);$inf=$dom->getElementsByTagNameNS(Rtc\Services\CteImportService::NS,'infCte')->item(0);$tree=XmlImportService::tree($inf);$tree['@attributes']=['versao'=>'4.00','Id'=>$inf->getAttribute('Id')];
foreach($tree['det'] as $index=>&$det)$det['@attributes']=['nItem'=>(string)($index+1)];unset($det);
check((new JsonImportService())->import(Json::encode(['CTeSimp'=>['infCte'=>$tree]]))['items']===$d['items'],'Adaptador JSON conhecido mantém nItem e bases próprias');
check((new JsonImportService())->import(Json::encode(Document::export($d)))===Document::normalize($d),'JSON próprio reimportável sem perder decimais');
foreach([
 'namespace'=>str_replace(Rtc\Services\CteImportService::NS,'urn:falso',$xml),
 'modelo'=>str_replace('<mod>57</mod>','<mod>97</mod>',$xml),
 'tipo'=>str_replace('<tpCTe>5</tpCTe>','<tpCTe>0</tpCTe>',$xml),
 'versao'=>str_replace('versao="4.00"','versao="3.00"',$xml),
 'numero duplicado'=>str_replace('nItem="2"','nItem="1"',$xml),
 'numero ausente'=>str_replace('nItem="2"','',$xml),
 'base duplicada'=>str_replace('<vBC>100.00</vBC>','<vBC>100.00</vBC><vBC>5.00</vBC>',$xml),
 'tomador duplicado'=>str_replace('</toma>', '</toma><toma/>',$xml),
 'det ausente'=>preg_replace('/<det\b.*?<\/det>/s','',$xml),
 'XXE'=>'<!DOCTYPE CTeSimp [<!ENTITY x SYSTEM "file:///C:/Windows/win.ini">]>'.$body
] as $name=>$bad)rejects(fn()=>$import->import($bad),'Rejeita '.$name);
$missing=$import->import(str_replace('<vBC>100.00</vBC>','',$xml));check($missing['items'][0]['base']===null&&count(CalculationService::issues($missing))>0,'Base ausente não vira valor recebido, carga, total ou zero');
check(!$validator->validate(str_replace('<vBC>100.00</vBC>','<vBC>100.00</vBC><vBC>1.00</vBC>',$xml))['valid'],'XSD rejeita mutação estrutural');
$d['operation']=array_replace($d['operation'],['cteContextConfirmed'=>true,'incidenceConfirmed'=>true,'incidenceUf'=>'SP','incidenceMunicipality'=>'3550308','apiExtra'=>['id'=>'teste-cte-simplificado']]);foreach($d['items'] as &$i)$i['classificationState']='confirmada';unset($i);
check(CalculationService::issues($d)===[],'Duas prestações conferidas aceitas sem limite artificial de item único');
$bad=$d;$bad['items'][0]['baseMode']='components';check(count(CalculationService::issues($bad))>0,'Componentes de NF-e bloqueados');
$service=new CalculationService();$bad=$d;$bad['items'][0]['apiExtra']['gComponentesBC']=[];rejects(fn()=>$service->payload($bad),'Não injeta componentes por apiExtra');
$result=$service->calculate($d);$client=new RtcClient('regular');
check($result['payload']['tpDoc']===97&&count($result['payload']['itens'])===2,'Payload usa discriminador oficial 97 e dois objetos');
check($result['response']===$client->request('POST','/calculadora/observabilidade/regime-geral',$result['payload']),'Integração REAL reproduz chamada direta sem substituir tipo por 57');
// Evidência do impedimento na versão instalada, não resultado calculado fictício.
if($result['engine']['versaoApp']==='1.7.3-a286b4b3'){
 check(!$result['totals']['complete']&&$result['totals']['ibsCbs']===null,'Regular atual mantém totais ausentes diante da rejeição');
 foreach($result['response']['objetos'] as $object)check(($object['erros'][0]['code']??'')==='REG-029','Regular atual informa REG-029 para cada prestação');
 $catalog=$client->request('GET','/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs',null,['data'=>'2026-12-11']);$linked=[];
 foreach($catalog as $row)foreach($row['tiposDfeClassificacao']??[] as $type)if((string)$type['tipo']==='97')$linked[]=$row['codigo'];
 check(!$linked,'Catálogo REAL V0074 não possui classificação vinculada ao tipo 97 na data testada');
}
$sn=$d;$sn['operation']=array_replace($sn['operation'],['regime'=>'simples','factDate'=>'2027-03-15','crt'=>'1']);foreach($sn['items'] as &$i){$i['baseKind']='simples';$i['activity']='05';$i['selectiveValue']='0.00';}unset($i);
$sr=$service->calculate($sn);check($sr['payload']['tpDoc']==='97','Simples preserva tipo Simplificado');
if(($sr['engine']['versaoApp']??'')==='1.0.2-89b6e559')check(!$sr['totals']['complete']&&str_contains($sr['trace']['responseRaw'],'VSN-015'),'Simples REAL atual rejeita 97 com VSN-015, sem inventar tributos');
foreach(['groups','draft'] as $format)rejects(fn()=>$format==='groups'?(new XmlExportService())->groups($result):(new XmlExportService())->draft($xml,$result),'Geração fiscal não homologada bloqueada: '.$format);
echo "$count verificações passaram; fixture sintética, chamadas reais e limitações do motor distinguidas.\n";
