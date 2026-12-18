<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Helpers\Json;

final class XmlBatch {
    public const MAX_FILES=100, MAX_BYTES=10485760, MAX_ITEMS=500;
    private const CONTEXT=['document','calculation','original','sourceDocument','sourceType','sourceHash'];
    public static function add(string $xml,string $name,string $duplicateAction='',string $replaceId=''):array {
        if(!in_array($duplicateAction,['','repeat','replace'],true))throw new \InvalidArgumentException('Opção de duplicidade inválida.');
        $records=$_SESSION['xmlBatch']??[];
        $doc=(new XmlImportService())->import($xml);$key=PersistentHistory::accessKey($doc);$hash=hash('sha256',$xml);$matches=[];
        foreach($records as $record){$existing=PersistentHistory::accessKey($record['source']);if(hash_equals(hash('sha256',$record['original']),$hash)||($doc['operation']['model']===$record['source']['operation']['model']&&$key!==null&&$existing!==null&&strtoupper($key)===strtoupper($existing)))$matches[]=['id'=>$record['id'],'name'=>$record['name']];}
        if($matches&&$duplicateAction==='')return ['duplicate'=>true,'matches'=>$matches];
        if($duplicateAction==='replace'){
            if(!in_array($replaceId,array_column($matches,'id'),true))throw new \InvalidArgumentException('O XML a substituir não corresponde ao documento enviado. Confira o lote novamente.');
            if(($_SESSION['xmlBatchActive']??null)===$replaceId)throw new \InvalidArgumentException('Finalize ou cancele a conferência deste documento antes de substituí-lo.');
            unset($records[$replaceId]);
        }
        if(count($records)>=self::MAX_FILES)throw new \InvalidArgumentException('O lote aceita até 100 arquivos. Remova um documento para continuar.');
        if(strlen($xml)+array_sum(array_column($records,'bytes'))>self::MAX_BYTES)throw new \InvalidArgumentException('O lote aceita até 10 MB de XML no total.');
        $items=count($doc['items']);foreach($records as $record)$items+=count($record['document']['items']);
        if($items>self::MAX_ITEMS)throw new \InvalidArgumentException('O lote aceita até 500 itens no total.');
        if(strlen(Json::encode($doc))+array_sum(array_column($records,'documentBytes'))>8388608)throw new \InvalidArgumentException('Os dados do lote excedem o limite de memória. Use um lote menor.');
        $id=bin2hex(random_bytes(16));$warning=null;$duplicates=[];
        try{$duplicates=(new PersistentHistory())->duplicates($doc);}catch(\Throwable){$warning='Não foi possível consultar duplicidades no histórico.';}
        $records[$id]=['id'=>$id,'name'=>mb_substr(basename(str_replace('\\','/',$name)),0,180),'original'=>$xml,'source'=>$doc,'document'=>$doc,'bytes'=>strlen($xml),'documentBytes'=>strlen(Json::encode($doc)),'reviewed'=>null,'calculation'=>null,'duplicates'=>count($duplicates),'warning'=>$warning];
        $_SESSION['xmlBatch']=$records;return self::summary($records[$id]);
    }
    private static function record(string $id):array {
        if(!preg_match('/^[a-f0-9]{32}$/D',$id)||!isset($_SESSION['xmlBatch'][$id]))throw new \InvalidArgumentException('Documento não encontrado neste lote.');return $_SESSION['xmlBatch'][$id];
    }
    private static function summary(array $r,?array $historyCounts=null,?string $historyWarning=null):array {
        $d=$r['document'];$key=PersistentHistory::accessKey($d);$historyDuplicates=$historyCounts===null?($historyWarning!==null?0:($r['duplicates']??0)):($key!==null?($historyCounts[strtoupper($key)]??0):0);$batchDuplicates=0;
        if($key!==null)foreach($_SESSION['xmlBatch']??[] as $other)if($other['id']!==$r['id']&&strtoupper(PersistentHistory::accessKey($other['document'])??'')===strtoupper($key))$batchDuplicates++;
        return ['id'=>$r['id'],'name'=>$r['name'],'model'=>$d['operation']['model'],'number'=>$d['operation']['number']??'','issuer'=>$d['issuer']['xNome']??'','recipientName'=>$d['recipient']['xNome']??'','addresses'=>self::addresses($r['source']),'items'=>count($d['items']),'regime'=>$d['operation']['regime'],'ready'=>$r['reviewed']===Document::fingerprint($d),'complete'=>$r['calculation']['totals']['complete']??false,'totals'=>$r['calculation']['totals']??null,'warnings'=>$r['calculation']['warnings']??[],'historyId'=>$r['calculation']['historyId']??null,'duplicates'=>$historyDuplicates+$batchDuplicates,'historyDuplicates'=>$historyDuplicates,'batchDuplicates'=>$batchDuplicates,'warning'=>$historyCounts===null?($historyWarning??$r['warning']):null];
    }
    private static function addresses(array $doc):array {
        $out=[];
        foreach(['issuer'=>$doc['issuer']['enderEmit']??[],'recipient'=>Document::destinationAddress($doc)] as $key=>$address){
            $city=$address['cMun']??'';
            if(!is_string($city)||!preg_match('/^\d{7}$/D',$city))continue;
            $expectedUf=Document::ufFromMunicipality($city);
            $uf=$address['UF']??($doc['operation']['model']==='91'?$expectedUf:null);
            if($expectedUf!==null&&$uf===$expectedUf)$out[$key]=['uf'=>$uf,'city'=>$city,'name'=>$address['xMun']??''];
        }
        return $out;
    }
    private static function groupDocument(array $r,array $filter):array {
        if(!in_array($filter['source']??'', ['issuer','recipient'],true))throw new \InvalidArgumentException('Escolha emitente ou destinatário.');
        $a=self::addresses($r['source'])[$filter['source']]??null;
        if(!$a||($filter['model']??'')!==$r['document']['operation']['model']||($filter['uf']??'')!==$a['uf']||($filter['city']??'')!==$a['city']||!empty($r['calculation']['totals']['complete']))throw new \InvalidArgumentException('Documento não corresponde ao grupo pendente selecionado.');
        $d=$r['document'];$d['operation']['batchIncidenceSource']=$filter['source'];$d['operation']['incidenceUf']=$a['uf'];$d['operation']['incidenceMunicipality']=$a['city'];$d['operation']['incidenceConfirmed']=true;
        foreach(['nfseContextConfirmed','cteContextConfirmed','bpeContextConfirmed','nf3eContextConfirmed'] as $key)$d['operation'][$key]=true;
        foreach($d['items'] as &$item)$item['classificationState']=preg_match('/^\d{6}$/D',$item['cClassTrib']??'')&&($d['operation']['regime']==='simples'||preg_match('/^\d{3}$/D',$item['cst']??''))?'confirmada':'pendente';unset($item);return $d;
    }
    public static function previewGroup(array $filter):array {
        $out=[];foreach($_SESSION['xmlBatch']??[] as $r){try{$d=self::groupDocument($r,$filter);}catch(\InvalidArgumentException){continue;}$out[]=['id'=>$r['id'],'name'=>$r['name'],'number'=>$d['operation']['number']??'','date'=>$d['operation']['factDate'],'regime'=>$d['operation']['regime'],'items'=>array_map(fn($i)=>array_intersect_key($i,array_flip(['number','description','base','cst','cClassTrib','nbs','cIndOp','cTribNac'])),$d['items']),'issues'=>CalculationService::issues($d)];}return $out;
    }
    public static function calculateGroupItem(string $id,array $filter,bool $confirmed):array {
        if(isset($_SESSION['xmlBatchActive']))throw new \InvalidArgumentException('Finalize ou cancele a conferência aberta antes de calcular o grupo.');
        if(!$confirmed)throw new \InvalidArgumentException('Confirme os parâmetros e local do grupo antes de calcular.');
        $r=self::record($id);$d=self::groupDocument($r,$filter);$issues=CalculationService::issues($d);if($issues)throw new \InvalidArgumentException(implode("\n",$issues));
        $bytes=strlen(Json::encode($d));$total=$bytes;foreach($_SESSION['xmlBatch'] as $other)if($other['id']!==$id)$total+=$other['documentBytes'];if($total>8388608)throw new \InvalidArgumentException('Os dados do lote excedem o limite de memória.');
        $r['document']=$d;$r['documentBytes']=$bytes;$r['reviewed']=Document::fingerprint($d);$_SESSION['xmlBatch'][$id]=$r;return self::calculate($id);
    }
    public static function listing():array {$records=array_filter($_SESSION['xmlBatch']??[],fn($r)=>empty($r['calculation']['historyId']));$counts=[];$warning=null;try{$keys=array_map(fn($r)=>PersistentHistory::accessKey($r['document']),$records);$counts=(new PersistentHistory())->duplicateCounts($keys);}catch(\Throwable){$counts=null;$warning='Não foi possível consultar o histórico agora; a informação anterior pode estar desatualizada.';}return ['records'=>array_values(array_map(fn($r)=>self::summary($r,$counts,$warning),$records)),'active'=>$_SESSION['xmlBatchActive']??null,'limits'=>['files'=>self::MAX_FILES,'bytes'=>self::MAX_BYTES,'items'=>self::MAX_ITEMS]];}
    public static function open(string $id):array {
        $r=self::record($id);
        if(!isset($_SESSION['xmlBatchPrevious'])){$_SESSION['xmlBatchPrevious']=[];foreach(self::CONTEXT as $key)if(array_key_exists($key,$_SESSION))$_SESSION['xmlBatchPrevious'][$key]=$_SESSION[$key];}
        $_SESSION['xmlBatchActive']=$id;$_SESSION['document']=$r['document'];$_SESSION['sourceDocument']=$r['source'];$_SESSION['original']=$r['original'];$_SESSION['sourceHash']=hash('sha256',$r['original']);$_SESSION['sourceType']='xml';$_SESSION['calculation']=$r['calculation'];
        return ['document'=>$r['document'],'calculation'=>$r['calculation'],'batchId'=>$id];
    }
    public static function restore():array {
        if(isset($_SESSION['xmlBatchPrevious'])){foreach(self::CONTEXT as $key)unset($_SESSION[$key]);foreach($_SESSION['xmlBatchPrevious'] as $key=>$value)$_SESSION[$key]=$value;}
        unset($_SESSION['xmlBatchPrevious'],$_SESSION['xmlBatchActive']);
        return ['document'=>$_SESSION['document']??=Document::newSimulation(),'calculation'=>$_SESSION['calculation']??null,'batchId'=>null];
    }
    public static function confirm(string $id,array $doc,bool $requireReady=true):array {
        $r=self::record($id);if(($_SESSION['xmlBatchActive']??null)!==$id)throw new \InvalidArgumentException('Abra o documento do lote antes de confirmar.');
        $doc['sourceTotals']=$r['source']['sourceTotals'];$original=[];foreach($r['source']['items'] as $item)$original[(string)$item['number']]=$item['originalTaxes']??[];foreach($doc['items'] as &$item){unset($item['originalTaxes']);if(isset($original[(string)$item['number']]))$item['originalTaxes']=$original[(string)$item['number']];}unset($item);
        $issues=CalculationService::issues($doc);if($requireReady&&$issues)throw new \InvalidArgumentException(implode("\n",$issues));
        if($doc['operation']['model']!==$r['source']['operation']['model']||($doc['operation']['accessKey']??null)!==($r['source']['operation']['accessKey']??null))throw new \InvalidArgumentException('Tipo e chave do documento devem preservar a origem do XML.');
        $otherBytes=0;$otherItems=0;foreach($_SESSION['xmlBatch'] as $other)if($other['id']!==$id){$otherBytes+=$other['documentBytes'];$otherItems+=count($other['document']['items']);}
        if(count($doc['items'])+$otherItems>self::MAX_ITEMS)throw new \InvalidArgumentException('O lote aceita até 500 itens no total.');
        if(strlen(Json::encode($doc))+$otherBytes>8388608)throw new \InvalidArgumentException('Documento excede o limite do lote.');
        $r['everCalculated']=($r['everCalculated']??false)||!empty($r['calculation']['totals']['complete']);
        $r['document']=$doc;$r['reviewed']=$issues?null:Document::fingerprint($doc);$r['documentBytes']=strlen(Json::encode($doc));
        $r['calculation']=isset($_SESSION['calculation'])&&$_SESSION['calculation']['fingerprint']===$r['reviewed']?$_SESSION['calculation']:null;
        $r['resultBytes']=$r['calculation']?strlen(Json::encode($r['calculation'])):0;
        $_SESSION['xmlBatch'][$id]=$r;return self::summary($r);
    }
    public static function calculate(string $id,?string $item=null):array {
        $r=self::record($id);if($item===null&&$r['reviewed']!==Document::fingerprint($r['document']))throw new \InvalidArgumentException('Confira e confirme este documento antes de calcular o lote.');
        if($item===null&&!empty($r['calculation']['totals']['complete']))return self::summary($r);
        if($item!==null&&!in_array($item,array_map('strval',array_column($r['document']['items'],'number')),true))throw new \InvalidArgumentException('Item não encontrado.');
        $result=(new CalculationService())->calculate($r['document'],$item);
        if($item!==null)$result=CalculationService::retainIndividualResults($r['document'],$result,$r['calculation']);
        $resultBytes=strlen(Json::encode($result));foreach($_SESSION['xmlBatch'] as $other)if($other['id']!==$id)$resultBytes+=$other['resultBytes']??0;if($resultBytes>16777216)throw new \RuntimeException('O resultado do lote excede o limite de memória. Processe menos documentos.');
        $r['everCalculated']=($r['everCalculated']??false)||!empty($result['totals']['complete']);
        if(!empty($result['totals']['complete']))unset($r['generalEdited']);
        $r['calculation']=$result;$r['resultBytes']=strlen(Json::encode($result));$_SESSION['xmlBatch'][$id]=$r;return self::summary($r);
    }
    public static function details(string $id):array {
        $record=self::record($id);
        return $record['calculation']??['document'=>$record['document'],'totals'=>['complete'=>false,'items'=>count($record['document']['items']),'calculated'=>0]];
    }
    public static function selected(array $ids):array {
        if(!array_is_list($ids)||!$ids||count($ids)>self::MAX_FILES)throw new \InvalidArgumentException('Selecione de 1 a 100 documentos calculados.');
        $out=[];foreach(array_unique($ids,SORT_REGULAR) as $id){if(!is_string($id))throw new \InvalidArgumentException('Identificador inválido.');$r=self::record($id);if(empty($r['calculation']['totals']['complete'])&&empty($r['everCalculated']))throw new \InvalidArgumentException('A conferência conjunta aceita somente documentos já calculados.');$out[]=['id'=>$id,'name'=>$r['name'],'addresses'=>self::addresses($r['source']),'generalEdited'=>$r['generalEdited']??false,'calculation'=>$r['calculation']??['document'=>$r['document'],'totals'=>['complete'=>false,'items'=>count($r['document']['items']),'calculated'=>0]]];}return $out;
    }
    public static function changeItem(string $id,string $number,string $action):array {
        $r=self::record($id);if(empty($r['everCalculated'])&&empty($r['calculation']['totals']['complete']))throw new \InvalidArgumentException('Calcule o documento antes da conferência conjunta.');
        if(!in_array($action,['duplicate','delete'],true))throw new \InvalidArgumentException('Ação inválida.');
        $d=$r['document'];$index=null;foreach($d['items'] as $i=>$it)if((string)$it['number']===$number)$index=$i;if($index===null)throw new \InvalidArgumentException('Item não encontrado.');
        if($action==='duplicate'){
            if(in_array($d['operation']['model'],['57','63','91','97'],true))
                throw new \InvalidArgumentException('Duplicação de prestações importadas indisponível neste documento.');
            $used=array_map('strval',array_merge(array_column($d['items'],'number'),array_column($r['source']['items'],'number')));
            $next=1;
            while(in_array((string)$next,$used,true))$next++;
            $copy=$d['items'][$index];
            $copy['number']=(string)$next;
            $copy['classificationState']='pendente';
            $copy['batchCopy']=true;
            unset($copy['originalTaxes'],$copy['batchIncidence']);
            array_splice($d['items'],$index+1,0,[$copy]);
        }else{
            array_splice($d['items'],$index,1);
        }
        $d=Document::normalize($d);$count=count($d['items']);$bytes=strlen(Json::encode($d));foreach($_SESSION['xmlBatch'] as $other)if($other['id']!==$id){$count+=count($other['document']['items']);$bytes+=$other['documentBytes'];}if($count>self::MAX_ITEMS||$bytes>8388608)throw new \InvalidArgumentException('Alteração excede os limites do lote.');
        $r['everCalculated']=true;$r['document']=$d;$r['documentBytes']=strlen(Json::encode($d));$r['reviewed']=CalculationService::issues($d)?null:Document::fingerprint($d);$r['calculation']=$action==='duplicate'?self::preserveUnchangedItems($r['calculation'],$d):null;$r['resultBytes']=$r['calculation']?strlen(Json::encode($r['calculation'])):0;$_SESSION['xmlBatch'][$id]=$r;return self::summary($r);
    }
    public static function editIncidence(string $id,?string $number,array $input):array {
        $r=self::record($id);
        if(empty($r['everCalculated'])&&empty($r['calculation']['totals']['complete']))throw new \InvalidArgumentException('Calcule o documento antes da conferência conjunta.');
        $d=$r['document'];
        if($number===null){
            if(count($d['items'])<2)throw new \InvalidArgumentException('A edição geral exige dois ou mais itens.');
            $indices=array_keys($d['items']);
        }else{
            $index=array_search($number,array_map('strval',array_column($d['items'],'number')),true);
            if($index===false)throw new \InvalidArgumentException('Item não encontrado.');
            $indices=[$index];
        }
        $local=null;
        if($d['operation']['regime']==='regular'){
            $local=$input['incidence']??null;
            if(!is_array($local)||($local['confirmed']??false)!==true)throw new \InvalidArgumentException('Confirme o local de incidência.');
            $source=$local['source']??null;
            $uf=$local['uf']??null;
            $city=$local['city']??null;
            if(!is_string($uf)||$uf!==Document::ufFromMunicipality($city))throw new \InvalidArgumentException('Informe UF e município IBGE compatíveis.');
            if($source!=='manual'&&(!in_array($source,['issuer','recipient'],true)||!isset(self::addresses($r['source'])[$source])))throw new \InvalidArgumentException('O endereço selecionado não está disponível no XML.');
            if($number===null){
                $d['operation']['batchIncidenceSource']=$source;
                $d['operation']['incidenceUf']=$uf;
                $d['operation']['incidenceMunicipality']=$city;
                $d['operation']['incidenceConfirmed']=true;
            }
        }
        foreach($indices as $index){
            if($local!==null){
                if($number===null)unset($d['items'][$index]['batchIncidence']);
                else $d['items'][$index]['batchIncidence']=$local;
            }
            if(($input['confirmClassification']??false)===true)$d['items'][$index]['classificationState']='confirmada';
        }
        $d=Document::normalize($d);
        if($d===$r['document'])return self::summary($r);
        $bytes=strlen(Json::encode($d));
        $total=$bytes;
        foreach($_SESSION['xmlBatch'] as $other)if($other['id']!==$id)$total+=$other['documentBytes'];
        if($total>8388608)throw new \InvalidArgumentException('Alteração excede os limites do lote.');
        $r['document']=$d;
        $r['documentBytes']=$bytes;
        $r['everCalculated']=true;
        $r['reviewed']=CalculationService::issues($d)?null:Document::fingerprint($d);
        if($number===null)$r['generalEdited']=true;
        $r['calculation']=$number===null?null:self::preserveUnchangedItems($r['calculation'],$d);
        $r['resultBytes']=$r['calculation']?strlen(Json::encode($r['calculation'])):0;
        if($r['resultBytes']>16777216)throw new \RuntimeException('O resultado do lote excede o limite de memória.');
        $_SESSION['xmlBatch'][$id]=$r;
        return self::summary($r);
    }
    private static function preserveUnchangedItems(?array $previous,array $document):?array {
        if(!$previous)return null;
        $unchanged=array_column($document['items'],null,'number');
        $original=array_column(Document::normalize($previous['document'])['items'],null,'number');
        $previous['document']['items']=array_values(array_filter($previous['document']['items'],fn($item)=>
            isset($unchanged[$item['number']],$original[$item['number']])&&$unchanged[$item['number']]===$original[$item['number']]));
        if(!$previous['document']['items'])return null;
        $previous['fingerprint']=Document::fingerprint($document);
        $latest=$previous;
        unset($latest['historyId']);
        $latest['document']['items']=[];
        $latest['partialSelection']=true;
        return CalculationService::retainIndividualResults($document,$latest,$previous);
    }
    public static function saveHistory(string $id):array {
        $r=self::record($id);$result=$r['calculation'];if(empty($result['totals']['complete']))throw new \InvalidArgumentException('Calcule todos os itens antes de salvar no histórico.');
        if(!empty($result['historyId']))return ['id'=>$result['historyId']];
        $saved=(new PersistentHistory())->save($result);if(!$saved)throw new \RuntimeException('Não foi possível salvar o cálculo.');$result['historyId']=$saved['id'];$r['calculation']=$result;$_SESSION['xmlBatch'][$id]=$r;
        $_SESSION['history']??=[];$historyId=bin2hex(random_bytes(8));$_SESSION['history'][$historyId]=['id'=>$historyId,'calculation'=>$result];if(count($_SESSION['history'])>20)array_shift($_SESSION['history']);return $saved;
    }
    public static function original(string $id):string {return self::record($id)['original'];}
    public static function remove(string $id):void {self::record($id);if(($_SESSION['xmlBatchActive']??null)===$id)self::restore();unset($_SESSION['xmlBatch'][$id]);}
    public static function clear():void {if(isset($_SESSION['xmlBatchActive']))self::restore();unset($_SESSION['xmlBatch']);}
}
