<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\{XmlImportService,JsonImportService,Document,XmlValidationService};
use Rtc\Helpers\Json;
$count=0;
function ok(bool $b,string $msg):void {global $count;if(!$b)throw new RuntimeException($msg);$count++;echo "OK $msg\n";}
function rejects(callable $fn,string $msg):void{try{$fn();}catch(Throwable){ok(true,$msg);return;}ok(false,$msg);}
$xml=file_get_contents(ROOT.'/samples/exemplo-nfe.xml');$svc=new XmlImportService();$d=$svc->import($xml);
ok(count($d['items'])===2,'NF-e com múltiplos produtos e namespace');
ok($d['sourceTotals']['ICMSTot']['vProd']==='249.90'&&$d['sourceTotals']['ICMSTot']['vNF']==='254.90','Totais originais de produtos e nota preservados como strings distintas');
$inf=$domForJson=XmlImportService::parse($xml)->getElementsByTagNameNS(XmlImportService::NS,'infNFe')->item(0);$tree=XmlImportService::tree($inf);$tree['@attributes']=['Id'=>$inf->getAttribute('Id'),'versao'=>'4.00'];foreach($tree['det'] as $k=>&$item)$item['@attributes']=['nItem'=>(string)($k+1)];unset($item);
ok(count((new JsonImportService())->import(Json::encode(['NFe'=>['infNFe'=>$tree]]))['items'])===2,'Adaptador JSON NF-e conhecido com atributos e múltiplos itens');
ok((new JsonImportService())->import(Json::encode(['NFe'=>['infNFe'=>$tree]]))['sourceTotals']['ICMSTot']===$d['sourceTotals']['ICMSTot'],'Adaptador JSON NF-e preserva totais originais sem conversão para float');
$totalsDom=XmlImportService::parse($xml);$totalsDom->getElementsByTagNameNS(XmlImportService::NS,'total')->item(0)->appendChild($totalsDom->createElementNS(XmlImportService::NS,'vNFTot','257.45'));$newTotals=$svc->import($totalsDom->saveXML());
ok($newTotals['sourceTotals']['vNFTot']==='257.45'&&$newTotals['sourceTotals']['ICMSTot']['vNF']==='254.90'&&(new JsonImportService())->import(Json::encode(Document::export($newTotals)))['sourceTotals']===$newTotals['sourceTotals'],'Fixture com vNFTot preserva total novo e legado distintos na reimportação JSON');
ok($d['items'][0]['components']['vICMS']==='0.00'&&!isset($d['items'][1]['components']['vICMS']),'Subgrupos ICMS diferentes; ausente preservado');
ok($d['items'][1]['discount']==='5.00'&&$d['items'][1]['freight']==='10.00','Frete e desconto');
ok(!isset($d['items'][0]['originalTaxes']['IBSCBS'])&&isset($d['items'][1]['originalTaxes']['IBSCBS']),'Com e sem IBS/CBS');
ok($d['operation']['incidenceConfirmed']===false&&$d['operation']['incidenceMunicipality']==='','Não inferir incidência');
$dom=XmlImportService::parse($xml);$xp=new DOMXPath($dom);$xp->registerNamespace('n',XmlImportService::NS);$second=$xp->query('//n:det')->item(1);$second->parentNode->removeChild($second);ok(count($svc->import($dom->saveXML())['items'])===1,'NF-e de um produto');
$auth='<nfeProc xmlns="'.XmlImportService::NS.'" versao="4.00">'.preg_replace('/<\?xml.*?\?>|<!--.*?-->/s','',$xml).'<protNFe versao="4.00"><infProt><cStat>100</cStat></infProt></protNFe></nfeProc>';
ok(count($svc->import($auth)['items'])===2,'nfeProc com protocolo fictício de teste');
rejects(fn()=>$svc->import('<NFe>'),'XML inválido');
rejects(fn()=>$svc->import('<!DOCTYPE NFe [<!ENTITY a SYSTEM "file:///C:/Windows/win.ini">]><NFe>&a;</NFe>'),'XXE e DTD bloqueados');
rejects(fn()=>$svc->import(str_replace(XmlImportService::NS,'urn:outro',$xml)),'Namespace incorreto bloqueado');
foreach(['<NFSe xmlns="http://www.sped.fazenda.gov.br/nfse" versao="1.00"><infNFSe/></NFSe>','<s:NFSe xmlns:s="http://www.sped.fazenda.gov.br/nfse" versao="1.00"><s:infNFSe/></s:NFSe>'] as $serviceXml){
    try{$svc->import($serviceXml);ok(false,'NFS-e incompleta deve ser rejeitada');}catch(InvalidArgumentException $e){ok(str_contains($e->getMessage(),'DPS'),'NFS-e nacional incompleta exige DPS, com ou sem prefixo');}
}
try{$svc->import('<!DOCTYPE NFSe [<!ENTITY x "teste">]><NFSe xmlns="http://www.sped.fazenda.gov.br/nfse">&x;</NFSe>');ok(false,'DTD deve ser rejeitado antes da identificação de tipo');}catch(InvalidArgumentException $e){ok(str_contains($e->getMessage(),'DTD'),'Proteção DTD permanece anterior à identificação de NFS-e');}
rejects(fn()=>$svc->import(str_replace('nItem="2"','nItem="1"',$xml)),'Numeração duplicada bloqueada');
$j=new JsonImportService();$own=$j->import(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));
ok(count($own['items'])===2,'JSON próprio');ok($j->import(Json::encode($own))===$own,'Reimportação JSON exata');
rejects(fn()=>$j->import('{'),'JSON inválido');rejects(fn()=>$j->import('{"fornecedorX":1}'),'JSON desconhecido');
$spoof=$own;$spoof['items'][0]['result']=['tribCalc'=>['vCBS'=>'999']];$spoof['items'][0]['values']=['cbs'=>'999'];$clean=$j->import(Json::encode($spoof));ok(!isset($clean['items'][0]['values'],$clean['items'][0]['result']),'Não aceitar resultados importados como execução oficial');
ok((new XmlValidationService())->validate(file_get_contents(ROOT.'/tests/grupos-real-inicial.xml'),true)['valid'],'Grupos reais com tipos XSD oficiais');
ok(!(new XmlValidationService())->validate($xml)['valid'],'NF-e sem assinatura falha no schema oficial');
ok(Rtc\Helpers\Csv::safeCell(' =1+1')==="' =1+1",'Fórmula CSV com espaço neutralizada');
ok(Rtc\Helpers\Csv::safeCell("\t=1+1")==="'\t=1+1",'Fórmula CSV com tabulação neutralizada');
ok(Rtc\Helpers\Csv::safeCell('100.01')==='100.01','CSV preserva decimal legítimo');
echo "$count testes de importação/segurança passaram.\n";
