<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\{JsonImportService,CalculationService,XmlExportService,XmlValidationService};
use Rtc\Helpers\{Json,Decimal};
use Rtc\Api\RtcClient;
$count=0;
function ok(bool $b,string $m):void{global $count;if(!$b)throw new RuntimeException($m);echo "OK $m\n";$count++;}
$d=(new JsonImportService())->import(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));
$d['operation']['incidenceConfirmed']=true;foreach($d['items'] as &$it)$it['classificationState']='confirmada';unset($it);
$svc=new CalculationService();$r=$svc->calculate($d);
ok($r['totals']['complete'],'Integração REAL Regular: dois itens calculados');
ok($r['document']['items'][0]['values']['cbs']==='1.80','CBS retornada pelo motor local');
ok($r['totals']['cbs']===$r['officialTotals']['tribCalc']['IBSCBSTot']['gCBS']['vCBS'],'Consolidação CBS idêntica à oficial');
ok($r['totals']['ibs']===$r['officialTotals']['tribCalc']['IBSCBSTot']['gIBS']['vIBS']||bccomp($r['totals']['ibs'],$r['officialTotals']['tribCalc']['IBSCBSTot']['gIBS']['vIBS'],16)===0,'Consolidação IBS idêntica à oficial');
$xml=(new XmlExportService())->groups($r);ok((new XmlValidationService())->validate($xml,true)['valid'],'Exportação grupos e validação XSD local e oficial REAL');
$bad=$d;$bad['items'][1]['cClassTrib']='999999';$badR=$svc->calculate($bad);ok(!$badR['totals']['complete']&&$badR['totals']['calculated']===1,'Erro real em apenas um produto mantém consolidado parcial');
$spec=Json::decode(file_get_contents(ROOT.'/docs/openapi/local-simples.json'));$example=$spec['paths']['/calculadora/observabilidade/simples-nacional/nao-assistido']['post']['requestBody']['content']['application/json']['examples']['NF-e — CRT 1']['value'];
$sn=(new JsonImportService())->import(Json::encode($example));$sn['items'][0]['classificationState']='confirmada';$snR=$svc->calculate($sn);ok($snR['totals']['complete']&&$snR['document']['items'][0]['values']['total']===$snR['officialTotals']['totalTributos'],'Integração REAL Simples com exemplo oficial');
$offlineSettings=Rtc\Services\Settings::get();$offlineSettings['regular_url']='http://127.0.0.1:19999/api';$off=(new CalculationService(new RtcClient('regular',$offlineSettings)))->calculate($d);ok(!$off['totals']['complete']&&$off['totals']['calculated']===0,'API indisponível não produz tributos');
// Os exemplos de tratamento abaixo são exclusivamente testes simulados de interpretação.
foreach(['integral','reducao','zero','diferimento'] as $case){$obj=['tribCalc'=>['IBSCBS'=>['gIBSCBS'=>['vBC'=>'100.00','gCBS'=>['pCBS'=>$case==='zero'?'0.00':'0.90','vCBS'=>$case==='zero'?'0.00':'0.90','gRed'=>['pRedAliq'=>'60.00'],'gDif'=>['vDif'=>'0.10']],'gIBSUF'=>['vIBSUF'=>'0.10'],'gIBSMun'=>['vIBSMun'=>'0.00'],'vIBS'=>'0.10']]]];$v=CalculationService::values($obj,'regular');ok($v['cbs']===$obj['tribCalc']['IBSCBS']['gIBSCBS']['gCBS']['vCBS'],'Interpretação simulada: '.$case.' preserva valor oficial, sem fórmula local');}
ok(Decimal::sum(['9999999999999.99','0.01'])==='10000000000000','Precisão além de float e sem arredondamento local');
$compare=CalculationService::compare(['originalTaxes'=>['IBSCBS'=>['gIBSCBS'=>['gCBS'=>['vCBS'=>'0.00']]]],'values'=>['cbs'=>'0.01']],'regular');ok($compare['cbs']['percentage']===null&&$compare['cbs']['difference']==='0.01','Comparação com original zero sem divisão por zero');
foreach([2,50] as $n){$items=[];for($i=1;$i<=$n;$i++)$items[]=['number'=>(string)$i,'status'=>'CALCULADO','values'=>['ibsCbs'=>'0.30','total'=>'99.00']];$sum=CalculationService::totals(['items'=>$items],'regular');ok(bccomp($sum['ibsCbs'],$n===2?'0.60':'15.00',16)===0,'Total IBS + CBS soma exatamente todos os '.$n.' itens, sem incluir IS');}
file_put_contents(ROOT.'/tests/resultado-integracao.json',Json::encode(['regular'=>$r,'simples'=>$snR,'partial'=>$badR,'tests'=>$count,'time'=>date(DATE_ATOM)]));
echo "$count testes de cálculo passaram. Casos simulados estão identificados.\n";
