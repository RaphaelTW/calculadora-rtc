<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
use Rtc\Helpers\Json;
use Rtc\Services\{Document,Settings,XmlImportService,JsonImportService,CalculationService,XmlExportService,XmlValidationService,TaxClassificationService,PersistentHistory};
use Rtc\Api\{RtcClient,Contract};
function respond(mixed $v,int $status=200): never {http_response_code($status);header('Content-Type: application/json; charset=utf-8');echo Json::encode($v);exit;}
function download(string $body,string $type,string $name): never {header('Content-Type: '.$type);header('Content-Disposition: attachment; filename="'.$name.'"');echo $body;exit;}
function documentInput(array $input): array {
    $d=Document::normalize($input['document']??throw new InvalidArgumentException('Documento obrigatório.'));
    // Tributação original vem exclusivamente da importação mantida no servidor.
    $orig=[];foreach($_SESSION['sourceDocument']['items']??[] as $it)$orig[$it['number']]=$it;
    foreach($d['items'] as &$it){unset($it['originalTaxes']);if(isset($orig[$it['number']]['originalTaxes']))$it['originalTaxes']=$orig[$it['number']]['originalTaxes'];}unset($it);
    $d=Rtc\Services\NfseBaseService::attach($d);
    if(isset($_SESSION['calculation'])&&Document::fingerprint($d)!==$_SESSION['calculation']['fingerprint'])unset($_SESSION['calculation']);
    $_SESSION['document']=$d;return $d;
}
try {
    $action=$_GET['action']??'init';
    $safe=['batch-list','engine-updates','init','status','contract','settings','history','persistent-history'];
    $input=[];
    if(!in_array($action,$safe,true)){
        if($_SERVER['REQUEST_METHOD']!=='POST')respond(['error'=>'Use POST.'],405);
        if(!hash_equals($_SESSION['csrf'],$_SERVER['HTTP_X_CSRF_TOKEN']??''))respond(['error'=>'Token CSRF inválido. Atualize a página.'],403);
        if((int)($_SERVER['CONTENT_LENGTH']??0)>Settings::get()['max_upload_mb']*1024*1024+65536)respond(['error'=>'Requisição excede limite de upload.'],413);
        if(str_contains($_SERVER['CONTENT_TYPE']??'','application/json')){$input=Json::decode(file_get_contents('php://input'));if(!is_array($input))throw new InvalidArgumentException('Corpo JSON deve ser objeto.');}
    }
    if($action==='init')respond(['csrf'=>$_SESSION['csrf'],'document'=>$_SESSION['document']??=Document::newSimulation(),'calculation'=>$_SESSION['calculation']??null,'batchId'=>$_SESSION['xmlBatchActive']??null]);
    if($action==='settings')respond(Settings::get());
    if($action==='save-settings')respond(Settings::save($input));
    if($action==='status'){
        session_write_close();
        $out=[];foreach(['regular','simples'] as $reg){try{$c=new RtcClient($reg);$out[$reg]=['connected'=>true,'version'=>$c->version()];}catch(Throwable $e){$out[$reg]=['connected'=>false,'error'=>$e->getMessage()];}}respond($out);
    }
    if($action==='engine-updates'){session_write_close();respond((new Rtc\Services\EngineUpdates())->check());}
    if($action==='contract'){ $reg=($_GET['regime']??'regular')==='simples'?'simples':'regular';respond((new Contract($reg))->spec); }
    if($action==='nfse-base'){
        if(!is_array($input['operation']??null)||!is_array($input['values']??null))throw new InvalidArgumentException('Dados da apuração da base inválidos.');
        $result=(new Rtc\Services\NfseBaseService())->calculate($input['operation'],$input['values'],($input['confirmed']??false)===true);$token=Rtc\Services\NfseBaseService::remember($result);respond(['baseCalculo'=>$result['baseCalculo'],'token'=>$token,'payload'=>$result['payload'],'engine'=>$result['engine']]);
    }
    if($action==='batch-group-preview')respond(['documents'=>Rtc\Services\XmlBatch::previewGroup($input['filter']??[])]);
    if($action==='batch-group-calculate')respond(Rtc\Services\XmlBatch::calculateGroupItem($input['id']??'', $input['filter']??[],($input['confirmed']??false)===true));
    if($action==='batch-list')respond(Rtc\Services\XmlBatch::listing());
    if($action==='batch-import'){
        $f=$_FILES['file']??null;if(!$f||$f['error']!==UPLOAD_ERR_OK||!is_uploaded_file($f['tmp_name'])||strtolower(pathinfo($f['name'],PATHINFO_EXTENSION))!=='xml')throw new InvalidArgumentException('Selecione um arquivo XML válido.');
        respond(Rtc\Services\XmlBatch::add(file_get_contents($f['tmp_name']),$f['name'],(string)($_POST['duplicateAction']??''),(string)($_POST['replaceId']??'')));
    }
    if($action==='batch-open')respond(Rtc\Services\XmlBatch::open($input['id']??''));
    if($action==='batch-close')respond(Rtc\Services\XmlBatch::restore());
    if($action==='batch-confirm'){Rtc\Services\XmlBatch::confirm($input['id']??'',documentInput($input));respond(Rtc\Services\XmlBatch::restore());}
    if($action==='batch-calculate')respond(Rtc\Services\XmlBatch::calculate($input['id']??''));
    if($action==='batch-save')respond(Rtc\Services\XmlBatch::saveHistory($input['id']??''));
    if($action==='batch-item-incidence')respond(Rtc\Services\XmlBatch::editIncidence($input['id']??'',(string)($input['item']??''),$input));
    if($action==='batch-document-incidence')respond(Rtc\Services\XmlBatch::editIncidence($input['id']??'',null,$input));
    if($action==='batch-item'){if(($input['action']??'')==='calculate')respond(Rtc\Services\XmlBatch::calculate($input['id']??'',(string)($input['item']??'')));respond(Rtc\Services\XmlBatch::changeItem($input['id']??'',(string)($input['item']??''),$input['action']??''));}
    if($action==='batch-draft'){Rtc\Services\XmlBatch::confirm($input['id']??'',documentInput($input),false);respond(Rtc\Services\XmlBatch::restore());}
    if(in_array($action,['batch-download-xml','download-original-xml'],true)){
        $xml=$action==='batch-download-xml'?Rtc\Services\XmlBatch::original($input['id']??''):(($_SESSION['sourceType']??'')==='xml'?($_SESSION['original']??null):null);if(!is_string($xml))throw new InvalidArgumentException('XML original não disponível.');
        $validation=(new XmlValidationService())->validate($xml);if(!$validation['valid'])throw new InvalidArgumentException('Download bloqueado: o XML original não passou no XSD oficial. Use a visualização do original para conferir.');download($xml,'application/xml; charset=utf-8','documento-original.xml');
    }
    if($action==='batch-selected'){if(!is_array($input['ids']??null))throw new InvalidArgumentException('Seleção inválida.');respond(['records'=>Rtc\Services\XmlBatch::selected($input['ids'])]);}
    if($action==='batch-xml')respond(['xml'=>Rtc\Services\XmlBatch::original($input['id']??'')]);
    if($action==='original-xml'){if(($_SESSION['sourceType']??'')!=='xml'||!isset($_SESSION['original']))throw new InvalidArgumentException('XML original não disponível nesta simulação.');respond(['xml'=>$_SESSION['original']]);}
    if($action==='batch-details')respond(['calculation'=>Rtc\Services\XmlBatch::details($input['id']??'')]);
    if($action==='batch-remove'){Rtc\Services\XmlBatch::remove($input['id']??'');respond(Rtc\Services\XmlBatch::listing());}
    if($action==='batch-clear'){Rtc\Services\XmlBatch::clear();respond(Rtc\Services\XmlBatch::listing());}
    if(in_array($action,['import-xml','import-json'],true)){
        if(isset($_SESSION['xmlBatchActive']))Rtc\Services\XmlBatch::restore();
        $content=$input['content']??null;
        if(isset($_FILES['file'])){$f=$_FILES['file'];if($f['error']!==UPLOAD_ERR_OK||!is_uploaded_file($f['tmp_name']))throw new InvalidArgumentException('Falha no upload. Verifique o limite do PHP e o arquivo.');$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));if($ext!==($action==='import-xml'?'xml':'json'))throw new InvalidArgumentException('Extensão de arquivo incompatível.');$content=file_get_contents($f['tmp_name']);}
        if(!is_string($content)||trim($content)==='')throw new InvalidArgumentException('Arquivo ou conteúdo vazio.');
        if(strlen($content)>Settings::get()['max_upload_mb']*1024*1024)throw new InvalidArgumentException('Arquivo excede limite configurado.');
        $doc=$action==='import-xml'?(new XmlImportService())->import($content):(new JsonImportService())->import($content);
        $doc=Rtc\Services\NfseBaseService::attach($doc);
        $_SESSION['original']=$content;$_SESSION['sourceType']=$action==='import-xml'?'xml':'json';$_SESSION['sourceHash']=hash('sha256',$content);$_SESSION['sourceDocument']=$doc;$_SESSION['document']=$doc;unset($_SESSION['calculation']);$duplicates=[];$historyError=null;try{$duplicates=(new PersistentHistory())->duplicates($doc);}catch(Throwable $e){$historyError='Histórico indisponível: confira o MySQL e a configuração.';}respond(['document'=>$doc,'historyDuplicates'=>$duplicates,'historyError'=>$historyError]);
    }
    if($action==='save'){ $d=documentInput($input);if(isset($_SESSION['calculation'])&&Document::fingerprint($d)!==$_SESSION['calculation']['fingerprint'])unset($_SESSION['calculation']);respond(['document'=>$d]);}
    if($action==='validate'){
        $d=documentInput($input);
        if(isset($input['item']))$d['items']=array_values(array_filter($d['items'],fn($i)=>(string)$i['number']===(string)$input['item']));
        $v=['issues'=>CalculationService::issues($d),'xsd'=>null];
        if(($input['includeXsd']??true)!==false&&($_SESSION['sourceType']??'')==='xml')$v['xsd']=(new XmlValidationService())->validate($_SESSION['original']);
        respond($v);
    }
    if($action==='calculate'){
        $d=documentInput($input);$previous=$_SESSION['calculation']??null;unset($_SESSION['calculation']);
        $only=isset($input['item'])?(string)$input['item']:null;
        $r=(new CalculationService())->calculate($d,$only);
        if($only!==null)$r=CalculationService::retainIndividualResults($d,$r,$previous);
        if(isset($_SESSION['xmlBatchActive'])){$_SESSION['calculation']=$r;respond($r);}
        try{$saved=(new PersistentHistory())->save($r);if($saved!==null)$r['historyId']=$saved['id'];}catch(Throwable $e){$r['warnings'][]='Histórico permanente indisponível: cálculo não foi salvo no banco. Confira o MySQL do XAMPP.';}
        $_SESSION['calculation']=$r;
        $_SESSION['history']??=[];$id=bin2hex(random_bytes(8));$_SESSION['history'][$id]=['id'=>$id,'calculation'=>$r];
        if(count($_SESSION['history'])>20)array_shift($_SESSION['history']);respond($r);
    }
    if($action==='dashboard-summary')respond((new PersistentHistory())->dashboardSummary());
    if($action==='persistent-history-page')respond((new PersistentHistory())->page((int)($input['page']??1),(string)($input['search']??''),(string)($input['start']??''),(string)($input['end']??''),(string)($input['dateType']??'issueDate')));
    if($action==='persistent-history')respond((new PersistentHistory())->list());
    if($action==='persistent-history-details')respond(['calculation'=>(new PersistentHistory())->get($input['id']??'')]);
    if($action==='persistent-history-disable'){ $ids=$input['ids']??[];if(!is_array($ids))throw new InvalidArgumentException('Seleção inválida.');respond(['ok'=>true,'disabled'=>(new PersistentHistory())->deactivate($ids)]); }
    if($action==='history'){respond(array_values(array_map(fn($h)=>['id'=>$h['id'],'date'=>$h['calculation']['processedAt'],'model'=>$h['calculation']['document']['operation']['model']??'55','number'=>$h['calculation']['document']['operation']['number'],'totals'=>$h['calculation']['totals'],'engine'=>$h['calculation']['engine']],$_SESSION['history']??[])));}
    if($action==='history-load'){$h=$_SESSION['history'][$input['id']??'']??throw new InvalidArgumentException('Histórico inexistente.');$_SESSION['document']=Document::normalize($h['calculation']['document']);unset($_SESSION['calculation'],$_SESSION['original'],$_SESSION['sourceDocument'],$_SESSION['sourceType'],$_SESSION['sourceHash']);respond(['document'=>$_SESSION['document']]);}
    if($action==='history-delete'){
        $ids=array_key_exists('ids',$input)?$input['ids']:[$input['id']??''];
        if(!is_array($ids)||!array_is_list($ids)||count($ids)<1||count($ids)>20)throw new InvalidArgumentException('Selecione de 1 a 20 cálculos para excluir.');
        foreach($ids as $id)if(!is_string($id)||!preg_match('/^[a-f0-9]{16}$/D',$id))throw new InvalidArgumentException('Identificador de histórico inválido.');
        $ids=array_values(array_unique($ids));
        foreach($ids as $id)if(!isset($_SESSION['history'][$id]))throw new InvalidArgumentException('Um cálculo selecionado não está mais no histórico. Atualize a lista e selecione novamente.');
        foreach($ids as $id)unset($_SESSION['history'][$id]);
        respond(['ok'=>true,'deleted'=>count($ids),'remaining'=>count($_SESSION['history']??[])]);
    }
    if($action==='clear'){unset($_SESSION['original'],$_SESSION['sourceDocument'],$_SESSION['calculation'],$_SESSION['sourceType']);$_SESSION['document']=Document::newSimulation();respond(['document'=>$_SESSION['document']]);}
    if($action==='catalog')respond((new TaxClassificationService())->query(($input['regime']??'regular')==='simples'?'simples':'regular',$input['path']??'',$input['parameters']??[],($input['refresh']??false)===true));
    if($action==='clear-cache'){foreach(glob(ROOT.'/storage/catalog-*.json') as $file)unlink($file);respond(['ok'=>true]);}
    if($action==='export'){
        $d=documentInput($input);$r=$_SESSION['calculation']??null;
        if($r&&Document::fingerprint($d)!==$r['fingerprint']){$r=null;unset($_SESSION['calculation']);}
        $format=$input['format']??'json';$prefix=match((string)$d['operation']['model']){'97'=>'CTE_SIMPLIFICADO_','63'=>'BPE_','65'=>'NFCE_','66'=>'NF3E_','57'=>'CTE_','91'=>'NFSE_',default=>'NFE_'};
        $name=$prefix.preg_replace('/[^0-9A-Za-z_-]/','',substr((string)$d['operation']['number'],0,40)).'_'.date('Ymd_His');$svc=new XmlExportService();
        if($format==='json')download(Json::encode(Document::export($d)+['calculation'=>$r]),'application/json; charset=utf-8',$name.'_SIMULACAO.json');
        if($format==='xml')download($svc->simulation($d,$r),'application/xml; charset=utf-8',$name.'_SIMULACAO_SEM_VALIDADE.xml');
        if($format==='csv'){
            $nfse=(string)$d['operation']['model']==='91';
            $stream=fopen('php://temp','r+');fwrite($stream,"\xEF\xBB\xBF");fputcsv($stream,['Item','Código','Descrição',in_array((string)$d['operation']['model'],['57','63','66'],true)?'NCM/NBS':($nfse?'NBS':'NCM'),'CFOP','CST','cClassTrib',in_array((string)$d['operation']['model'],['57','63','91'],true)?'Serviço':'Produto','Base','CBS','IBS UF','IBS Município','IBS','IS','Total tributos','Status'],';');
            $idx=[];foreach($r['document']['items']??[] as $it)$idx[$it['number']]=$it;
            foreach($d['items'] as $it){$res=$idx[$it['number']]??[];$row=[$it['number'],$it['code']??'',$it['description']??'',(in_array((string)$d['operation']['model'],['57','63','66'],true)?(($it['nbs']??'')?:($it['ncm']??'')):($it[$nfse?'nbs':'ncm']??'')),$it['cfop']??'',$it['cst']??'',$it['cClassTrib']??'',$it['productValue']??''];foreach(['base','cbs','ibsState','ibsCity','ibs','is','total'] as $k)$row[]=$res['values'][$k]??'';$row[]=$res['status']??'PENDENTE';$row=array_map([Rtc\Helpers\Csv::class,'safeCell'],$row);fputcsv($stream,$row,';');}rewind($stream);download(stream_get_contents($stream),'text/csv; charset=utf-8',$name.'_TRIBUTOS.csv');
        }
        if(!$r)throw new RuntimeException('Calcule os dados atuais antes de exportar resultados oficiais.');
        if($format==='groups')download($svc->groups($r),'application/xml; charset=utf-8',$name.'_GRUPOS_SEM_AUTORIZACAO.xml');
        if($format==='draft'){
            if(($_SESSION['sourceType']??'')!=='xml')throw new RuntimeException('Minuta exige NF-e XML original com dados completos.');
            download($svc->draft($_SESSION['original'],$r),'application/xml; charset=utf-8',$name.'_MINUTA_SEM_AUTORIZACAO.xml');
        }
        if(in_array($format,['payload','response','trace','results'],true)){
            $output=$r[$format==='results'?'document':$format];
            if($format==='trace'&&isset($r['nfseValidation']))$output=['calculation'=>$r['trace'],'nfseValidation'=>$r['nfseValidation']];
            if(!empty($r['combinedIndividualResults'])&&$format!=='results')$output=['aviso'=>'Execuções individuais originais; não representam uma resposta consolidada do motor.','executions'=>array_map(fn($execution)=>$format==='trace'&&isset($execution['nfseValidation'])?['calculation'=>$execution['trace'],'nfseValidation'=>$execution['nfseValidation']]:($execution[$format]??null),$r['executions'])];
            download(Json::encode($output),'application/json; charset=utf-8',$name.'_'.strtoupper($format).'.json');
        }
        throw new InvalidArgumentException('Formato desconhecido.');
    }
    respond(['error'=>'Ação inexistente.'],404);
}catch(PDOException $e){respond(['error'=>'Não foi possível acessar o banco de histórico local.'],503);}catch(InvalidArgumentException|JsonException $e){respond(['error'=>$e->getMessage()],422);}catch(Throwable $e){respond(['error'=>$e instanceof RuntimeException?$e->getMessage():'Falha interna. Consulte os testes e a configuração local.'],503);}
