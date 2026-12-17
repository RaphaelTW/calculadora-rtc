<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
use Rtc\Api\RtcRegularClient;
use Rtc\Services\{JsonImportService,CalculationService,XmlExportService,XmlValidationService};
use Rtc\Helpers\Json;
// Fixtures sintéticas de contrato: não atestam enquadramento de uma operação real.
$count=0;$evidence=['at'=>date(DATE_ATOM),'scope'=>'NF-e Regular; fixtures sintéticas executadas no motor REAL; sem homologação fiscal universal','cases'=>[]];
function check(bool $value,string $label):void{global $count;if(!$value)throw new RuntimeException($label);$count++;echo "OK $label\n";}
$client=new RtcRegularClient();$evidence['engine']=$client->version();$evidence['contractSha256']=hash_file('sha256',ROOT.'/docs/openapi/local-regular.json');
$catalog=$client->request('GET','/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs',null,['data'=>'2026-12-11']);$classes=array_column($catalog,null,'codigo');
$base=(new JsonImportService())->import(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));$base['items']=[$base['items'][0]];$base['operation']['incidenceConfirmed']=true;$base['operation']['factDate']='2026-12-11T10:00:00-03:00';$base['items'][0]['classificationState']='confirmada';unset($base['items'][0]['ncm']);
function fixture(string $code):array{global $base,$classes;check(isset($classes[$code]),'Classificação presente no catálogo real: '.$code);check(in_array('55',array_column($classes[$code]['tiposDfeClassificacao'],'tipo'),true),'Catálogo vincula classificação à NF-e: '.$code);$d=$base;$d['items'][0]['cClassTrib']=$code;$d['items'][0]['cst']=substr($code,0,3);return $d;}
function executeCase(string $name,array $doc,string $expected,?bool $complete=null):array{global $client,$evidence;
 $r=(new CalculationService())->calculate($doc);$direct=$client->request('POST','/calculadora/observabilidade/regime-geral',$r['payload']);
 check(Json::encode($r['response'])===Json::encode($direct),$name.': resposta integral coincide com chamada direta');
 check(($r['document']['items'][0]['status']??'')===$expected,$name.': estado '.$expected);
 check($r['totals']['complete']===($complete??in_array($expected,['CALCULADO','CALCULO_SIMULADO'],true)),$name.': completude coerente');
 if($r['totals']['complete'])foreach(['cbs'=>['gCBS','vCBS'],'ibs'=>['gIBS','vIBS']] as $key=>[$group,$field]){ $official=$r['officialTotals']['tribCalc']['IBSCBSTot'][$group][$field]??null;check($official!==null&&$r['totals'][$key]!==null&&bccomp($r['totals'][$key],$official,16)===0,$name.': total decimal '.$key.' coincide com o motor');}
 $evidence['cases'][$name]=['catalog'=>$GLOBALS['classes'][$doc['items'][0]['cClassTrib']]??null,'calculation'=>$r];return $r;
}
function xmlValid(array $r,string $label):void{$xml=(new XmlExportService())->groups($r);check((new XmlValidationService())->validate($xml,true)['valid'],$label.': grupos validados no XSD e motor oficial');}
function governmentXmlBlocked(array $r,string $name,string $layer='local'):void{global $evidence;$error=null;try{(new XmlExportService())->groups($r);}catch(RuntimeException $e){$error=$e->getMessage();}
 $specific=$layer==='local'?is_string($error)&&str_contains($error,'Grupos incompatíveis com XSD')&&str_contains($error,'tpOperGov')&&str_contains($error,'enumeration'):is_string($error)&&str_contains($error,'Motor oficial HTTP 422')&&str_contains($error,'cvc-enumeration-valid');
 check($specific,$name.': incompatibilidade '.$layer.' preserva bloqueio XML');$evidence['cases'][$name]['xmlBlock']=['layer'=>$layer,'error'=>$error];}
function blocked(array $r,string $label):void{check($r['document']['items'][0]['values']['cbs']===null&&$r['document']['items'][0]['values']['ibs']===null,$label.': ausência não convertida em zero');$didBlock=false;try{(new XmlExportService())->groups($r);}catch(RuntimeException){$didBlock=true;}check($didBlock,$label.': exportação incompleta bloqueada');}
foreach(range(1,7) as $n){$cc='62000'.$n;$r=executeCase('mono-'.$cc,fixture($cc),'NAO_IMPLEMENTADO');check(($r['response']['objetos'][0]['erros'][0]['code']??'')==='CAL-007','Monofasia '.$cc.': impedimento específico do motor preservado');blocked($r,$cc);}
$r=executeCase('credito-zfm-810001',fixture('810001'),'NAO_IMPLEMENTADO');blocked($r,'810001');
foreach(['000003','000004'] as $cc){check(!empty($classes[$cc]['indicaCreditoPresumidoFornecedor']),'Indicador de crédito no catálogo: '.$cc);$r=executeCase('credito-indicador-'.$cc,fixture($cc),'CALCULADO');$trib=$r['response']['objetos'][0]['tribCalc']['IBSCBS'];check(!isset($trib['gCredPresOper'])&&!isset($trib['gCredPresIBSZFM']),'Indicador '.$cc.' não é valor de crédito calculado');xmlValid($r,$cc);}
foreach(['200022','550001'] as $cc){$d=fixture($cc);$r=executeCase('grupo-regular-ausente-'.$cc,$d,'INCONSISTENCIA_ENTRADA');check(($r['response']['objetos'][0]['erros'][0]['code']??'')==='REG-009',$cc.': grupo exigido pelo motor');blocked($r,$cc);
 $d['items'][0]['apiExtra']=['tributacaoRegular'=>['cst'=>'000','cClassTrib'=>'000001']];$r=executeCase('grupo-regular-presente-'.$cc,$d,'CALCULADO');check(isset($r['response']['objetos'][0]['tribCalc']['IBSCBS']['gIBSCBS']['gTribRegular']),$cc.': tributação regular preservada');xmlValid($r,$cc);
}
$deferred=executeCase('diferimento',fixture('510001'),'CALCULADO');$g=$deferred['response']['objetos'][0]['tribCalc']['IBSCBS']['gIBSCBS'];foreach(['gCBS','gIBSUF','gIBSMun'] as $tax)check(isset($g[$tax]['gDif'])&&bccomp($g[$tax]['gDif']['pDif'],'100',16)===0,'Diferimento integral retornado: '.$tax);xmlValid($deferred,'Diferimento');
$reducers=$client->request('GET','/calculadora/dados-abertos/redutores-compra-governamental');$evidence['governmentReducers']=$reducers;
foreach(range(1,6) as $entity)foreach(range(1,5) as $operation){$d=$base;$d['operation']['apiExtra']=['gCompraGov'=>['tpEnteGov'=>$entity,'tpOperGov'=>$operation]];$name='gov-'.$entity.'-'.$operation;$r=executeCase($name,$d,'CALCULADO');check(isset($r['response']['objetos'][0]['tribCalc']['IBSCBS']['gIBSCBS']['gTribCompraGov']),$name.': grupo de compra governamental retornado');if($operation===5)governmentXmlBlocked($r,$name);elseif($entity>4||$operation>2)governmentXmlBlocked($r,$name,'motor');else xmlValid($r,$name);}
// Combinação suportada: compra governamental + diferimento; não presume combinação legal geral.
$d=fixture('510001');$d['operation']['apiExtra']=['gCompraGov'=>['tpEnteGov'=>1,'tpOperGov'=>5]];$r=executeCase('gov-com-diferimento',$d,'CALCULADO');check(isset($r['response']['objetos'][0]['tribCalc']['IBSCBS']['gIBSCBS']['gCBS']['gDif']),'Combinação preserva diferimento');governmentXmlBlocked($r,'gov-com-diferimento');
$d['operation']['apiExtra']['gCompraGov']['tpOperGov']=1;$r=executeCase('gov-com-diferimento-xml',$d,'CALCULADO');xmlValid($r,'gov-com-diferimento-xml');
// Observabilidade: erro num produto não deve transformar os demais em falha ou fabricar total definitivo.
$d=$base;$d['items'][]=fixture('620001')['items'][0];$d['items'][1]['number']='2';$r=executeCase('misto-integral-monofasia',$d,'CALCULADO',false);
check(!$r['totals']['complete']&&$r['totals']['calculated']===1&&$r['document']['items'][1]['status']==='NAO_IMPLEMENTADO','Misto: subtotal parcial e impedimento individual preservados');
// Fronteiras monetárias: valores da fixture, sem taxas ou resultado fiscal local.
foreach(['510001','200035'] as $cc){$template=fixture($cc);if($cc==='200035'){$template['items'][0]['ncm']='34011190';$applicable=$client->request('GET','/calculadora/dados-abertos/classificacoes-tributarias/ncm-aplicavel',null,['cClassTrib'=>$cc,'ncm'=>'34011190','dataOcorrenciaFatoGerador'=>'2026-12-11']);check(($applicable['valido']??false)===true,'NCM/redução conferidos na data da fixture');$evidence['reductionApplicability']=$applicable;}
 foreach(['0.00','0.01','999999999.99'] as $amount){$d=$template;$d['items'][0]['base']=$amount;$r=executeCase('fronteira-'.$cc.'-'.$amount,$d,'CALCULADO');check(bccomp($r['document']['items'][0]['values']['base'],$amount,16)===0,'Base decimal preservada: '.$cc.' '.$amount);}}
$d=$base;$d['items'][]=fixture('200022')['items'][0];$d['items'][1]['number']='2';$r=executeCase('misto-integral-grupo-ausente',$d,'CALCULADO',false);check(($r['response']['objetos'][1]['erros'][0]['code']??'')==='REG-009'&&$r['totals']['calculated']===1,'Misto: requisito de grupo não contamina item válido');
$gov=$evidence['cases']['gov-1-1']['calculation'];$xml=(new XmlExportService())->groups($gov);$dom=Rtc\Services\XmlImportService::parse($xml);$xp=new DOMXPath($dom);$xp->registerNamespace('n','http://www.portalfiscal.inf.br/nfe');
check($xp->evaluate('string(/n:infNFe/n:ide/n:gCompraGov/n:tpEnteGov)')==='1'&&$xp->evaluate('string(/n:infNFe/n:ide/n:gCompraGov/n:tpOperGov)')==='1','Envelope conserva grupo governamental do motor');
foreach(['ente-invalido','redutor-invalido','ide-livre','grupo-duplicado'] as $mutation){$copy=Rtc\Services\XmlImportService::parse($xml);$path=new DOMXPath($copy);$path->registerNamespace('n','http://www.portalfiscal.inf.br/nfe');$ide=$path->query('/n:infNFe/n:ide')->item(0);$group=$path->query('n:gCompraGov',$ide)->item(0);
 if($mutation==='ente-invalido')$path->query('n:tpEnteGov',$group)->item(0)->nodeValue='99';
 if($mutation==='redutor-invalido')$path->query('n:pRedutor',$group)->item(0)->nodeValue='texto';
 if($mutation==='ide-livre')$ide->appendChild($copy->createElementNS('http://www.portalfiscal.inf.br/nfe','campoInventado','1'));
 if($mutation==='grupo-duplicado')$ide->appendChild($group->cloneNode(true));
 check(!(new XmlValidationService())->validate($copy->saveXML(),true)['valid'],'Envelope estrito rejeita '.$mutation);
}
$evidence['checks']=$count;file_put_contents(ROOT.'/storage/test-special-treatments.json',Json::encode($evidence));echo "$count verificações; evidências em storage/test-special-treatments.json (não versionado).\n";
