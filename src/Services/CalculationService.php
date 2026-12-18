<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Api\{RtcClient,RtcRegularClient,RtcSimplesNacionalClient};
use Rtc\Helpers\{Decimal,Json};
final class CalculationService {
    public function __construct(private ?RtcClient $client=null) {}
    public static function issues(array $d): array {
        $errors=[];$op=$d['operation'];
        $nfse=(string)($op['model']??'55')==='91';
        $bpe=(string)($op['model']??'55')==='63';
        $nf3e=(string)($op['model']??'55')==='66';
        if($nf3e&&($op['nf3eContextConfirmed']??false)!==true)$errors[]='NF3e: confirme o fato gerador e contexto da instalação.';
        $cte=in_array((string)($op['model']??'55'),['57','97'],true);
        if($cte){if(($op['cteContextConfirmed']??false)!==true)$errors[]='CT-e: confirme o regime, fato gerador e tomador da prestação.';if((string)$op['model']==='57'&&count($d['items'])!==1)$errors[]='CT-e exige uma prestação agregada.';}
        if($nfse&&($op['nfseContextConfirmed']??false)!==true)$errors[]='NFS-e: confirme expressamente o regime, fato gerador e competência.';
        if($bpe&&($op['bpeContextConfirmed']??false)!==true)$errors[]='BP-e: confirme regime, fato gerador e comprador da passagem.';
        if(!$d['items'])$errors[]='Adicione ao menos um produto ou serviço.';
        if($nfse&&count($d['items'])!==1)$errors[]='NFS-e exige um serviço agregado da DPS.';
        $fact=(string)($op['factDate']??'');
        $pattern=$op['regime']==='regular'?'/^(\d{4})-(\d{2})-(\d{2})T([01]\d|2[0-3]):[0-5]\d:[0-5]\d(?:Z|[+-](?:0\d|1[0-4]):[0-5]\d)$/D':'/^(\d{4})-(\d{2})-(\d{2})(?:T([01]\d|2[0-3]):[0-5]\d:[0-5]\d(?:Z|[+-](?:0\d|1[0-4]):[0-5]\d))?$/D';
        if(!preg_match($pattern,$fact,$parts)||!checkdate((int)($parts[2]??0),(int)($parts[3]??0),(int)($parts[1]??0)))$errors[]='Informe fato gerador válido em ISO 8601, com horário e fuso no Regime Regular.';
        if($op['regime']==='regular'){
            if(!preg_match('/^[A-Z]{2}$/D',$op['incidenceUf']??''))$errors[]='Informe a UF de incidência.';
            if(!preg_match('/^\d{7}$/D',$op['incidenceMunicipality']??''))$errors[]='Informe o município IBGE de incidência (7 dígitos).';
            if(($op['incidenceConfirmed']??false)!==true)$errors[]='Confirme expressamente o local de incidência.';
        }
        if($nfse&&$op['regime']==='simples'){
            $option=$op['nfse']['opSimpNac']??'';
            if(!in_array($option,['1','2','3','4'],true))$errors[]='NFS-e: informe a opção pelo Simples Nacional (opSimpNac).';
            foreach(['regApIBSCBSSN','regApTribSN'] as $field){$value=$op['nfse'][$field]??'';
                if(in_array($option,['3','4'],true)&&!in_array($value,['1','2','3'],true))$errors[]='NFS-e: informe '.$field.' para ME/EPP ou opção pendente.';
                if(in_array($option,['1','2'],true)&&$value!=='')$errors[]='NFS-e: não informe '.$field.' para não optante ou MEI, conforme o contrato.';
            }
        }
        foreach($d['items'] as $it){
            $p='Item '.$it['number'].': ';
            if($nf3e&&(($it['baseMode']??'manual')!=='manual'||($it['baseKind']??'')!=='regular'))$errors[]=$p.'NF3e exige base IBS/CBS conferida; componentes NF-e não se aplicam.';
            if($bpe){if(($it['baseKind']??'')!==$op['regime']||($it['baseMode']??'manual')!=='manual')$errors[]=$p.'BP-e exige base específica do regime conferida, sem componentes NF-e.';}
            if($cte){if(($it['baseKind']??'')!==$op['regime'])$errors[]=$p.'confira a base específica do regime do CT-e.';if(($it['baseMode']??'manual')!=='manual')$errors[]=$p.'componentes de base NF-e não se aplicam ao CT-e.';}
            if($nfse){
                if(!preg_match('/^\d{9}$/D',$it['nbs']??''))$errors[]=$p.'informe o NBS da NFS-e (9 dígitos).';
                if(!preg_match('/^\d{6}$/D',$it['cIndOp']??''))$errors[]=$p.'informe o indicador de operação cIndOp (6 dígitos).';
                if(isset($it['cTribNac'])&&$it['cTribNac']!==''&&$it['cTribNac']!==null&&!preg_match('/^(?:\d{4}|\d{6})$/D',$it['cTribNac']))$errors[]=$p.'cTribNac deve ter 4 ou 6 dígitos.';
                if(!empty($it['ncm']))$errors[]=$p.'NFS-e utiliza NBS; não informe NCM.';
                if(($it['baseKind']??'')!==$op['regime'])$errors[]=$p.'confira a base específica do regime da NFS-e.';
                if(($it['baseMode']??'manual')!=='manual')$errors[]=$p.'NFS-e exige base conferida; os componentes NF-e não se aplicam.';
            }
            if(!preg_match('/^\d{6}$/D',$it['cClassTrib']??''))$errors[]=$p.'cClassTrib pendente.';
            if(($it['classificationState']??'')!=='confirmada')$errors[]=$p.'confirme a classificação tributária.';
            if($op['regime']==='regular'&&!preg_match('/^\d{3}$/D',$it['cst']??''))$errors[]=$p.'CST pendente.';
            if(($it['baseMode']??'manual')==='manual'&&(!isset($it['base'])||$it['base']==='')&&!(!$nfse&&!$cte&&!$nf3e&&!$bpe&&$op['regime']==='regular'&&isset($it['apiExtra']['impostoSeletivo'])))$errors[]=$p.'informe a base de cálculo.';
            if(($it['baseMode']??'manual')==='components'&&($it['componentsConfirmed']??false)!==true)$errors[]=$p.'confirme todos os componentes da base, inclusive zeros aplicáveis.';
        }
        return $errors;
    }
    public function calculate(array $doc,?string $only=null): array {
        $d=Document::normalize($doc);
        $originalOperation=$d['operation'];
        if($only!==null)$d['items']=array_values(array_filter($d['items'],fn($i)=>(string)$i['number']===$only));
        $hasItemIncidence=$d['operation']['regime']==='regular'&&array_filter($d['items'],fn($i)=>isset($i['batchIncidence']));
        if($hasItemIncidence){
            if($only===null&&count($d['items'])>1){
                // The official contract has one incidence location per request.
                foreach($d['items'] as $item){
                    $issues=self::issues(self::withItemIncidence($d,$item));
                    if($issues)throw new \InvalidArgumentException(implode("\n",$issues));
                }
                $combined=null;
                foreach($d['items'] as $item){
                    $latest=$this->calculate($doc,(string)$item['number']);
                    $combined=self::retainIndividualResults($doc,$latest,$combined);
                }
                return $combined;
            }
            $d=self::withItemIncidence($d,$d['items'][0]);
        }
        $reg=$d['operation']['regime'];$op=$d['operation'];
        $issues=self::issues($d);
        if($issues)throw new \InvalidArgumentException(implode("\n",$issues));
        $client=$this->client??($reg==='regular'?new RtcRegularClient():new RtcSimplesNacionalClient());
        $payload=$this->payload($d);$version=null;$response=null;$trace=[];$failure=null;
        $nfseValidation=null;
        if((string)$op['model']==='91'){
            $validator=$reg==='regular'?$client:new RtcRegularClient();$nfseValidation=['engine'=>$validator->version(),'items'=>[]];
            foreach($d['items'] as $item){$check=['cClassTrib'=>$item['cClassTrib'],'cIndOp'=>$item['cIndOp'],'nbs'=>$item['nbs'],'dataOcorrenciaFatoGerador'=>substr($op['factDate'],0,10)];if(!empty($item['cTribNac']))$check['cTribNac']=$item['cTribNac'];
                $nfseValidation['items'][]=(new NfseValidationService())->validate($validator,$check);
            }
        }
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
            $it['comparison']=self::compare($it,$reg,(string)$op['model']);
        }unset($it);
        $d['operation']=$originalOperation;
        $result=['document'=>$d,'payload'=>$payload,'response'=>$response,'trace'=>$trace,'engine'=>$version,'processedAt'=>date(DATE_ATOM),'fingerprint'=>Document::fingerprint($doc),'partialSelection'=>$only!==null||(bool)$hasItemIncidence,'totals'=>self::totals($d,$reg),'officialTotals'=>$response['total']??null];
        if($hasItemIncidence)$result['combinedIndividualResults']=true;
        $result['warnings']=[];
        if((string)$op['model']==='97'){
            foreach($d['items'] as $item)foreach($item['result']['erros']??[] as $error)if(($error['code']??'')==='REG-029'){$result['warnings'][]='CT-e Simplificado: o catálogo do motor não vincula esta classificação ao tipo 97. O documento foi importado, mas o cálculo não foi confirmado. Não substitua o tipo por CT-e comum.';break 2;}
            if($failure&&str_contains((string)($trace['responseRaw']??''),'VSN-015'))$result['warnings'][]='CT-e Simplificado: esta versão do motor Simples Nacional não suporta o tipo 97 (VSN-015). Nenhum tributo foi calculado.';
        }
        if($nfseValidation!==null){$result['nfseValidation']=$nfseValidation;foreach($nfseValidation['items'] as $validation)if(isset($validation['warning']))$result['warnings'][]=$validation['warning'];}
        $result['datasetReferenceSha256']=Settings::datasetReference();
        $result['connectionReference']=Settings::get()[$reg.'_url'];
        if(isset($trace['headers']['x-warning-dados-simulados']))$result['warnings'][]='O motor sinalizou dados simulados: código '.$trace['headers']['x-warning-dados-simulados'].'. Consulte a descrição no contrato OpenAPI.';
        foreach($d['items'] as $it)if(($it['status']??'')==='CALCULO_SIMULADO'||($it['result']['calculoSimulado']??false))$result['warnings'][]='Item '.$it['number'].': cálculo simulado pelo motor oficial.';
        foreach($d['items'] as $it)if(isset($it['result']['tribCalc']['IS']['pISEspec']))$result['warnings'][]='Item '.$it['number'].': resposta contém pISEspec legado. A exportação usa adRemIS, conforme o contrato e o XSD, somente se os dois valores forem equivalentes. A resposta original é preservada.';
        if($only!==null)$result['warnings'][]='Cálculo individual: o consolidado corresponde somente ao item selecionado.';
        return $result;
    }
    private static function withItemIncidence(array $document,array $item):array {
        $document['items']=[$item];
        if(isset($item['batchIncidence'])){
            $local=$item['batchIncidence'];
            $document['operation']['incidenceUf']=$local['uf'];
            $document['operation']['incidenceMunicipality']=$local['city'];
            $document['operation']['incidenceConfirmed']=$local['confirmed'];
        }
        return $document;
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
            return array_intersect_key($result,array_flip(['payload','response','trace','engine','processedAt','officialTotals','datasetReferenceSha256','connectionReference','nfseValidation']));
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
        $latest['warnings']=array_filter($merged['items'],fn($item)=>isset($item['batchIncidence']))
            ?['Os totais somam apenas os itens calculados. A incidência por item está registrada nas execuções oficiais. Use uma exportação de simulação.']
            :['Cálculos individuais preservados para os dados atuais. O total soma os itens calculados; para grupos XML e minuta, use Calcular todos.'];
        foreach($latest['executions'] as $execution)foreach($execution['nfseValidation']['items']??[] as $validation)if(isset($validation['warning']))$latest['warnings'][]=$validation['warning'];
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
        $nfse=(string)($op['model']??'55')==='91';
        if($reg==='regular')$p+=['dhFatoGerador'=>(new \DateTimeImmutable($op['factDate']))->format(DATE_ATOM),'municipio'=>(int)$op['incidenceMunicipality'],'uf'=>$op['incidenceUf'],'tpDoc'=>(int)($op['model']??'55')];
        else {$p+=['data'=>substr($op['factDate'],0,10),'tpDoc'=>(string)($op['model']??'55')];if(!$nfse)$p['CRT']=(string)($op['crt']??'');else foreach(['opSimpNac','regApIBSCBSSN','regApTribSN'] as $key)if(isset($op['nfse'][$key])&&$op['nfse'][$key]!=='')$p[$key]=$op['nfse'][$key];}
        // Os campos de contexto têm origem no formulário; extras só acrescentam grupos documentados.
        if(array_intersect(array_keys($extra),array_merge(array_keys($p),['itens'])))throw new \InvalidArgumentException('Parâmetro da operação duplicado em apiExtra. Utilize o campo correspondente do formulário.');
        if($nfse&&array_intersect(array_keys($extra),['CRT','tpRegimeIBSCBS','opSimpNac','regApIBSCBSSN','regApTribSN']))throw new \InvalidArgumentException('NFS-e: use os campos específicos de regime; CRT e tpRegimeIBSCBS são exclusivos de NF-e.');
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
            else {if(!empty($it['activity']))$i['cAtivSN']=$it['activity'];if(!$nfse&&(!isset($it['selectiveValue'])||$it['selectiveValue']===''))throw new \InvalidArgumentException('Item '.$it['number'].': Simples exige vIS informado, inclusive zero quando não aplicável.');if(isset($it['selectiveValue'])&&$it['selectiveValue']!=='')$i['valorImpostoSeletivo']=$it['selectiveValue'];if($nfse)foreach(['tribISSQN','tpRetISSQN','tpBM'] as $key)if(isset($it['nfse'][$key]))$i[$key]=$it['nfse'][$key];}
            $itemExtra=$it['apiExtra']??[];
            if(array_intersect(array_keys($itemExtra),array_keys($i)))throw new \InvalidArgumentException('Item '.$it['number'].': parâmetro duplicado em apiExtra. Utilize o campo correspondente do formulário.');
            if(in_array((string)$op['model'],['57','63','66','97'],true)&&array_intersect(array_keys($itemExtra),['gComponentesBC','baseCalculo']))throw new \InvalidArgumentException('CT-e/NF3e: use a base conferida; componentes NF-e não são aplicáveis.');
            if($nfse&&array_intersect(array_keys($itemExtra),['gComponentesBC','ncm','baseCalculo','tribISSQN','tpRetISSQN','tpBM']))throw new \InvalidArgumentException('NFS-e: use os campos específicos; componentes NF-e e NCM não são aplicáveis.');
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
    public static function compare(array $it,string $reg,string $model='55'): array {
        $o=$it['originalTaxes']??[];$v=$it['values']??[];$fields=['cbs'=>$o['IBSCBS']['gIBSCBS']['gCBS']['vCBS']??null,'ibs'=>$o['IBSCBS']['gIBSCBS']['vIBS']??null,'is'=>$o['IS']['vIS']??null];$out=[];
        if($model==='91')$fields=['cbs'=>$o['IBSCBS']['totCIBS']['gCBS']['vCBS']??null,'ibs'=>$o['IBSCBS']['totCIBS']['gIBS']['vIBSTot']??null,'is'=>null];
        foreach($fields as $k=>$orig)if($orig!==null && isset($v[$k])){$diff=Decimal::diff($v[$k],$orig);$out[$k]=['original'=>$orig,'recalculated'=>$v[$k],'difference'=>$diff,'percentage'=>Decimal::percent($diff,$orig),'status'=>bccomp($diff,'0',16)===0?'igual':'divergente','tolerance'=>'Sem tolerância presumida; comparação decimal exata.'];}
        if(isset($o['IBSCBS']))$out['classification']=['original'=>$model==='91'?($o['DPSIBSCBS']['valores']['trib']['gIBSCBS']['cClassTrib']??null):($o['IBSCBS']['cClassTrib']??null),'used'=>$it['cClassTrib']??null];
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
