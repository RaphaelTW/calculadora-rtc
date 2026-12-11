<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Api\{RtcClient,RtcRegularClient,RtcSimplesNacionalClient};
use Rtc\Helpers\{Decimal,Json};
final class CalculationService {
    public function __construct(private ?RtcClient $client=null) {}
    public static function issues(array $d): array {
        $errors=[];$op=$d['operation'];
        if(!$d['items'])$errors[]='Adicione ao menos um produto.';
        $fact=(string)($op['factDate']??'');
        $pattern=$op['regime']==='regular'?'/^(\d{4})-(\d{2})-(\d{2})T([01]\d|2[0-3]):[0-5]\d:[0-5]\d(?:Z|[+-](?:0\d|1[0-4]):[0-5]\d)$/D':'/^(\d{4})-(\d{2})-(\d{2})(?:T([01]\d|2[0-3]):[0-5]\d:[0-5]\d(?:Z|[+-](?:0\d|1[0-4]):[0-5]\d))?$/D';
        if(!preg_match($pattern,$fact,$parts)||!checkdate((int)($parts[2]??0),(int)($parts[3]??0),(int)($parts[1]??0)))$errors[]='Informe fato gerador válido em ISO 8601, com horário e fuso no Regime Regular.';
        if($op['regime']==='regular'){
            if(!preg_match('/^[A-Z]{2}$/D',$op['incidenceUf']??''))$errors[]='Informe a UF de incidência.';
            if(!preg_match('/^\d{7}$/D',$op['incidenceMunicipality']??''))$errors[]='Informe o município IBGE de incidência (7 dígitos).';
            if(($op['incidenceConfirmed']??false)!==true)$errors[]='Confirme expressamente o local de incidência.';
        }
        foreach($d['items'] as $it){
            $p='Item '.$it['number'].': ';
            if(!preg_match('/^\d{6}$/D',$it['cClassTrib']??''))$errors[]=$p.'cClassTrib pendente.';
            if(($it['classificationState']??'')!=='confirmada')$errors[]=$p.'confirme a classificação tributária.';
            if($op['regime']==='regular'&&!preg_match('/^\d{3}$/D',$it['cst']??''))$errors[]=$p.'CST pendente.';
            if(($it['baseMode']??'manual')==='manual'&&(!isset($it['base'])||$it['base']==='')&&!($op['regime']==='regular'&&isset($it['apiExtra']['impostoSeletivo'])))$errors[]=$p.'informe a base de cálculo.';
            if(($it['baseMode']??'manual')==='components'&&($it['componentsConfirmed']??false)!==true)$errors[]=$p.'confirme todos os componentes da base, inclusive zeros aplicáveis.';
        }
        return $errors;
    }
    public function calculate(array $doc,?string $only=null): array {
        $d=Document::normalize($doc);$reg=$d['operation']['regime'];$op=$d['operation'];
        if($only!==null)$d['items']=array_values(array_filter($d['items'],fn($i)=>(string)$i['number']===$only));
        $issues=self::issues($d);
        if($issues)throw new \InvalidArgumentException(implode("\n",$issues));
        $client=$this->client??($reg==='regular'?new RtcRegularClient():new RtcSimplesNacionalClient());
        $payload=$this->payload($d);$version=null;$response=null;$trace=[];$failure=null;
        try {
            $version=$client->version();
            $response=$client->request('POST',$reg==='regular'?'/calculadora/observabilidade/regime-geral':'/calculadora/observabilidade/simples-nacional/nao-assistido',$payload);
            if(!is_array($response)||!isset($response['objetos'])||!is_array($response['objetos']))throw new \RuntimeException('Resposta do motor sem objetos; cálculo não confirmado.');
        } catch(\Throwable $e){$failure=$e->getMessage();}
        $trace=$client->last;
        $byId=[];foreach($response['objetos']??[] as $obj){$n=(string)($obj['nObj']??'');if(isset($byId[$n]))throw new \RuntimeException('Motor retornou número de item duplicado.');$byId[$n]=$obj;}
        foreach($d['items'] as &$it){
            $obj=$byId[$it['number']]??null;
            if($failure||!$obj){$it['status']='FALHA_TECNICA';$it['error']=$failure??'Motor não retornou este item.';continue;}
            $it['status']=$obj['estadoItem']??'NAO_CONFIRMADO';$it['result']=$obj;
            $it['values']=self::values($obj,$reg);
            $it['comparison']=self::compare($it,$reg);
        }unset($it);
        $result=['document'=>$d,'payload'=>$payload,'response'=>$response,'trace'=>$trace,'engine'=>$version,'processedAt'=>date(DATE_ATOM),'fingerprint'=>Document::fingerprint($doc),'partialSelection'=>$only!==null,'totals'=>self::totals($d,$reg),'officialTotals'=>$response['total']??null];
        $result['warnings']=[];
        $result['datasetReferenceSha256']=Settings::datasetReference();
        $result['connectionReference']=Settings::get()[$reg.'_url'];
        if(isset($trace['headers']['x-warning-dados-simulados']))$result['warnings'][]='O motor sinalizou dados simulados: código '.$trace['headers']['x-warning-dados-simulados'].'. Consulte a descrição no contrato OpenAPI.';
        foreach($d['items'] as $it)if(($it['status']??'')==='CALCULO_SIMULADO'||($it['result']['calculoSimulado']??false))$result['warnings'][]='Item '.$it['number'].': cálculo simulado pelo motor oficial.';
        foreach($d['items'] as $it)if(isset($it['result']['tribCalc']['IS']['pISEspec']))$result['warnings'][]='Item '.$it['number'].': resposta contém pISEspec legado. A exportação usa adRemIS, conforme o contrato e o XSD, somente se os dois valores forem equivalentes. A resposta original é preservada.';
        if($only!==null)$result['warnings'][]='Cálculo individual: o consolidado corresponde somente ao item selecionado.';
        return $result;
    }
    public static function retainIndividualResults(array $document,array $latest,?array $previous): array {
        $fingerprint=Document::fingerprint($document);
        if(($latest['fingerprint']??null)!==$fingerprint)throw new \InvalidArgumentException('Resultado não corresponde ao documento atual.');
        $compatible=$previous&&($previous['fingerprint']??null)===$fingerprint
            &&!empty($latest['engine'])&&($previous['engine']??null)===$latest['engine']
            &&($previous['datasetReferenceSha256']??null)===$latest['datasetReferenceSha256']
            &&($previous['connectionReference']??null)===$latest['connectionReference'];
        $executions=$compatible?($previous['executions']??[]):[];$items=[];
        $record=static function(array $result):array {
            return array_intersect_key($result,array_flip(['payload','response','trace','engine','processedAt','officialTotals','datasetReferenceSha256','connectionReference']));
        };
        if($compatible){
            $oldId=hash('sha256',Json::encode([$previous['payload'],$previous['processedAt']]));
            foreach($previous['document']['items'] as $item){
                if(!isset($item['status']))continue;
                $item['executionId']??=$oldId;$items[(string)$item['number']]=$item;
                if(!isset($executions[$item['executionId']]))$executions[$item['executionId']]=$record($previous);
            }
        }
        $latestId=hash('sha256',Json::encode([$latest['payload'],$latest['processedAt']]));
        $executions[$latestId]=$record($latest);
        foreach($latest['document']['items'] as $item){$item['executionId']=$latestId;$items[(string)$item['number']]=$item;}
        $merged=Document::normalize($document);
        foreach($merged['items'] as &$item)if(isset($items[(string)$item['number']]))$item=$items[(string)$item['number']];unset($item);
        $active=array_fill_keys(array_column($merged['items'],'executionId'),true);
        $latest['executions']=array_intersect_key($executions,$active);
        $latest['document']=$merged;$latest['totals']=self::totals($merged,$merged['operation']['regime']);
        $latest['combinedIndividualResults']=true;
        // Raw payload/response and officialTotals still describe the most recent request only.
        // Each retained item points to its original execution, without synthesizing an official response.
        $latest['warnings']=['Cálculos individuais preservados para os dados atuais. O total soma os itens calculados; para grupos XML e minuta, use Calcular todos.'];
        foreach($latest['executions'] as $execution)if(isset($execution['trace']['headers']['x-warning-dados-simulados']))$latest['warnings'][]='Uma execução preservada contém aviso de dados simulados do motor oficial.';
        foreach($merged['items'] as $item){
            if(($item['status']??'')==='CALCULO_SIMULADO'||($item['result']['calculoSimulado']??false))$latest['warnings'][]='Item '.$item['number'].': cálculo simulado pelo motor oficial.';
            if(isset($item['result']['tribCalc']['IS']['pISEspec']))$latest['warnings'][]='Item '.$item['number'].': resposta contém pISEspec legado; o original foi preservado.';
        }
        return $latest;
    }
    public function payload(array $d): array {
        $op=$d['operation'];$reg=$op['regime'];
        $extra=$op['apiExtra']??[];
        $p=['id'=>$extra['id']??bin2hex(random_bytes(12)),'versao'=>$extra['versao']??($reg==='regular'?'0.0.1':'3.0.0')];
        unset($extra['id'],$extra['versao']);
        if($reg==='regular')$p+=['dhFatoGerador'=>(new \DateTimeImmutable($op['factDate']))->format(DATE_ATOM),'municipio'=>(int)$op['incidenceMunicipality'],'uf'=>$op['incidenceUf'],'tpDoc'=>55];
        else $p+=['data'=>substr($op['factDate'],0,10),'tpDoc'=>'55','CRT'=>(string)($op['crt']??'')];
        // Os campos de contexto têm origem no formulário; extras só acrescentam grupos documentados.
        if(array_intersect(array_keys($extra),array_merge(array_keys($p),['itens'])))throw new \InvalidArgumentException('Parâmetro da operação duplicado em apiExtra. Utilize o campo correspondente do formulário.');
        $p=$p+$extra;$p['itens']=[];
        foreach($d['items'] as $it){
            $i=['numero'=>(int)$it['number'],'cClassTrib'=>$it['cClassTrib']];
            if($reg==='regular')$i['cst']=$it['cst'];
            foreach(['ncm','nbs'] as $k)if(!empty($it[$k]))$i[$k]=$it[$k];
            if(($it['baseMode']??'manual')==='components'){
                if($reg!=='regular')throw new \InvalidArgumentException('No Simples informe a base de receita bruta conforme o contrato específico.');
                $required=array_keys((new RtcRegularClient())->contract->schema('ComponentesBaseCalculoInput')['properties']);
                foreach($required as $key)if(!isset($it['components'][$key])||$it['components'][$key]==='')throw new \InvalidArgumentException('Item '.$it['number'].': confirme o componente '.$key.' (zero quando efetivamente não aplicável).');
                $i['gComponentesBC']=$it['components'];
            }elseif(isset($it['base'])&&$it['base']!=='')$i['baseCalculo']=$it['base'];
            if($reg==='regular') {if(isset($it['quantity'])&&$it['quantity']!=='')$i['quantidade']=$it['quantity'];if(!empty($it['unit']))$i['unidade']=$it['unit'];}
            else {if(!empty($it['activity']))$i['cAtivSN']=$it['activity'];if(!isset($it['selectiveValue'])||$it['selectiveValue']==='')throw new \InvalidArgumentException('Item '.$it['number'].': Simples exige vIS informado, inclusive zero quando não aplicável.');$i['valorImpostoSeletivo']=$it['selectiveValue'];}
            $itemExtra=$it['apiExtra']??[];
            if(array_intersect(array_keys($itemExtra),array_keys($i)))throw new \InvalidArgumentException('Item '.$it['number'].': parâmetro duplicado em apiExtra. Utilize o campo correspondente do formulário.');
            $i=$i+$itemExtra;
            $p['itens'][]=$i;
        }return $p;
    }
    public static function values(array $obj,string $reg): array {
        $t=$obj['tribCalc']??[];
        if($reg==='simples')return ['base'=>$t['vBC']??null,'cbs'=>$t['vCBSSN']??null,'cbsRate'=>$t['pCBSSN']??null,'ibs'=>$t['vIBSSN']??null,'ibsRate'=>$t['pIBSSN']??null,'ibsCbs'=>Decimal::sum([$t['vIBSSN']??null,$t['vCBSSN']??null]),'ibsState'=>null,'ibsCity'=>null,'is'=>$t['IS']['valor']??null,'total'=>$t['totalItem']??null,'pendingCbs'=>$t['vCBSPendSusp']??null,'pendingIbs'=>$t['vIBSPendSusp']??null];
        $g=$t['IBSCBS']['gIBSCBS']??[];
        $v=['base'=>$g['vBC']??null,'cbs'=>$g['gCBS']['vCBS']??null,'cbsRate'=>$g['gCBS']['pCBS']??null,'ibsState'=>$g['gIBSUF']['vIBSUF']??null,'stateRate'=>$g['gIBSUF']['pIBSUF']??null,'ibsCity'=>$g['gIBSMun']['vIBSMun']??null,'cityRate'=>$g['gIBSMun']['pIBSMun']??null,'ibs'=>$g['vIBS']??null,'is'=>$t['IS']['vIS']??null];
        $v['ibsCbs']=Decimal::sum([$v['ibs'],$v['cbs']]);
        if(isset($t['IBSCBS']['gIBSCBSMono'])){
            $mono=$t['IBSCBS']['gIBSCBSMono'];
            $v['cbs']=$mono['vTotCBSMonoItem']??null;$v['ibs']=$mono['vTotIBSMonoItem']??null;
            $v['ibsCbs']=Decimal::sum([$v['ibs'],$v['cbs']]);
        }
        $v['total']=isset($t['IS'])?Decimal::sum([$v['ibs'],$v['cbs'],$v['is']]):$v['ibsCbs'];
        return $v;
    }
    public static function compare(array $it,string $reg): array {
        $o=$it['originalTaxes']??[];$v=$it['values']??[];$fields=['cbs'=>$o['IBSCBS']['gIBSCBS']['gCBS']['vCBS']??null,'ibs'=>$o['IBSCBS']['gIBSCBS']['vIBS']??null,'is'=>$o['IS']['vIS']??null];$out=[];
        foreach($fields as $k=>$orig)if($orig!==null && isset($v[$k])){$diff=Decimal::diff($v[$k],$orig);$out[$k]=['original'=>$orig,'recalculated'=>$v[$k],'difference'=>$diff,'percentage'=>Decimal::percent($diff,$orig),'status'=>bccomp($diff,'0',16)===0?'igual':'divergente','tolerance'=>'Sem tolerância presumida; comparação decimal exata.'];}
        if(isset($o['IBSCBS']))$out['classification']=['original'=>$o['IBSCBS']['cClassTrib']??null,'used'=>$it['cClassTrib']??null];
        return $out;
    }
    public static function totals(array $d,string $reg): array {
        $ok=array_values(array_filter($d['items'],fn($i)=>in_array($i['status']??'',['CALCULADO','CALCULO_SIMULADO'],true)));
        $t=['items'=>count($d['items']),'calculated'=>count($ok),'complete'=>count($ok)===count($d['items']) && count($ok)>0];
        foreach(['base','cbs','ibsState','ibsCity','ibs','is','ibsCbs','total'] as $k)$t[$k]=Decimal::sum(array_map(fn($i)=>$i['values'][$k]??null,$ok));
        foreach(['productValue','freight','discount'] as $k)$t[$k]=Decimal::sum(array_map(fn($i)=>$i[$k]??null,$d['items']));
        $t['invoiceTotal']=null;return $t;
    }
}
