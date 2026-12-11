<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\{JsonImportService,CalculationService,XmlExportService};
use Rtc\Api\RtcRegularClient;
use Rtc\Helpers\Json;
$count=0;
function ok(bool $b,string $m):void{global $count;if(!$b)throw new RuntimeException($m);$count++;echo "OK $m\n";}
$d=(new JsonImportService())->import(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));$d['items']=[$d['items'][0]];$d['operation']['incidenceConfirmed']=true;$d['items'][0]['classificationState']='confirmada';
$c=new RtcRegularClient();$r=[];
// Combinações confirmadas contra o catálogo de aplicabilidade do próprio motor antes do cálculo.
foreach([['200003','10063021','Alíquota zero (Anexo I)'],['200035','34011190','Redução (higiene)'],['510001','27160000','Diferimento (energia)']] as [$cc,$ncm,$label]){
 $applicable=$c->request('GET','/calculadora/dados-abertos/classificacoes-tributarias/ncm-aplicavel',null,['cClassTrib'=>$cc,'ncm'=>$ncm,'dataOcorrenciaFatoGerador'=>'2026-01-01']);
 ok(($applicable['valido']??false)===true,'Catálogo REAL confirma NCM/classificação: '.$label);
 $case=$d;$case['items'][0]['cClassTrib']=$cc;$case['items'][0]['cst']=substr($cc,0,3);$case['items'][0]['ncm']=$ncm;
 $result=(new CalculationService())->calculate($case);$r[$label]=['applicable'=>$applicable,'calculation'=>$result];
 ok($result['totals']['complete'],'REAL '.$label.' processado pelo motor');
 ok((new Rtc\Services\XmlValidationService())->validate((new XmlExportService())->groups($result),true)['valid'],'Grupos XML reais e XSD: '.$label);
 if($cc==='200003')ok(bccomp($result['document']['items'][0]['values']['cbs'],'0',16)===0,'Alíquota zero retornada pelo motor');
 if($cc==='200035')ok(isset($result['document']['items'][0]['result']['tribCalc']['IBSCBS']['gIBSCBS']['gCBS']['gRed']),'Grupo de redução retornado pelo motor');
 if($cc==='510001')ok(isset($result['document']['items'][0]['result']['tribCalc']['IBSCBS']['gIBSCBS']['gCBS']['gDif']),'Grupo de diferimento retornado pelo motor');
}
$components=$d;$components['items'][0]['baseMode']='components';$components['items'][0]['componentsConfirmed']=true;$components['items'][0]['components']=array_fill_keys(array_keys($c->contract->schema('ComponentesBaseCalculoInput')['properties']),'0.00');$components['items'][0]['components']['vProd']='100.00';$components['items'][0]['components']['vFrete']='10.00';$components['items'][0]['components']['vDesc']='5.00';$r['components']=(new CalculationService())->calculate($components);
ok($r['components']['totals']['complete']&&bccomp($r['components']['document']['items'][0]['values']['base'],'105.00',16)===0,'REAL base por componentes com frete e desconto');
$future=$d;$future['operation']['factDate']='2027-01-01T00:00:00-03:00';$r['future']=(new CalculationService())->calculate($future);
ok(!$r['future']['totals']['complete'],'REAL mudança de vigência exige parâmetros adicionais e não presume alíquotas');
$missing=$d;unset($missing['items'][0]['cClassTrib']);ok(count(CalculationService::issues($missing))>0,'Classificação ausente bloqueia cálculo');
$sim=(new JsonImportService())->import(file_get_contents(ROOT.'/tests/simulador-regular-20261211.json'));$sim['operation']['incidenceConfirmed']=true;$sim['items'][0]['classificationState']='confirmada';$simR=(new CalculationService())->calculate($sim);$r['simulador']=$simR;
ok($simR['document']['items'][0]['values']['cbs']==='1.80'&&$simR['document']['items'][0]['values']['ibs']==='0.20'&&bccomp($simR['totals']['total'],'2.00',16)===0,'Comparação REAL com simulador web observado em 11/12/2026: CBS 1.80, IBS 0.20, total 2.00');
$is=$sim;$is['operation']['factDate']='2027-01-01T03:00:00-03:00';$is['items'][0]['ncm']='24021000';unset($is['items'][0]['base']);
$nominal=$c->contract->schema('AliquotasNominaisInput')['properties'];$isRates=$c->contract->schema('AliquotasNominaisImpostoSeletivo')['properties'];
$is['items'][0]['apiExtra']=['impostoSeletivo'=>['cst'=>'000','cClassTrib'=>'000001','baseCalculo'=>'200.00','unidade'=>'VN','quantidade'=>'1'],'aliquotasNominais'=>['cbs'=>$nominal['cbs']['example'],'ibsEstadual'=>$nominal['ibsEstadual']['example'],'ibsMunicipal'=>$nominal['ibsMunicipal']['example'],'impostoSeletivo'=>['adValorem'=>$isRates['adValorem']['example'],'adRem'=>$isRates['adRem']['example']]]];
$isR=(new CalculationService())->calculate($is);$r['is_simulado_pelo_motor']=$isR;
ok($isR['document']['items'][0]['status']==='CALCULO_SIMULADO'&&$isR['document']['items'][0]['values']['is']==='20.50'&&count($isR['warnings'])>0,'IS executado no motor REAL com alíquotas EXEMPLO: estado e avisos de simulação preservados');
ok((new Rtc\Services\XmlValidationService())->validate((new XmlExportService())->groups($isR),true)['valid'],'Grupos IS/CBS/IBS simulados pelo motor passam no XSD e validador oficial');
ok(isset($isR['response']['objetos'][0]['tribCalc']['IS']['pISEspec']),'Adaptação XML preserva resposta original de auditoria');
$inconsistent=$isR;$inconsistent['response']['objetos'][0]['tribCalc']['IS']['pISEspec']='999';$blocked=false;try{(new XmlExportService())->groups($inconsistent);}catch(RuntimeException){$blocked=true;}ok($blocked,'Campos legados de IS divergentes bloqueiam exportação');
file_put_contents(ROOT.'/tests/tratamentos-reais.json',Json::encode($r));echo "$count testes adicionais passaram.\n";
