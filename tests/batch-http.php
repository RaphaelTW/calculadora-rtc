<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
use Rtc\Helpers\Json;
$name='rtc_test_'.bin2hex(random_bytes(8));
if(!preg_match('/^rtc_test_[a-f0-9]{16}$/D',$name))throw new RuntimeException('Nome de banco de teste inválido.');
$cfg=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];
$admin=new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4',(string)($cfg['history_db_user']??'root'),(string)($cfg['history_db_password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$admin->exec('CREATE DATABASE `'.$name.'` CHARACTER SET utf8mb4');$admin->exec('USE `'.$name.'`');
Rtc\Services\HistoryMigrations::apply($admin);
$process=null;$cookie=tempnam(sys_get_temp_dir(),'rtc-hist-');$socket=stream_socket_server('tcp://127.0.0.1:0',$errno,$error);if(!$socket)throw new RuntimeException('Porta temporária indisponível.');$address=stream_socket_get_name($socket,false);fclose($socket);$base='http://'.$address.'/';
function requestHistory(string $action,?array $data=null,?string $csrf=null):array{global $base,$cookie;$ch=curl_init($base.'api/index.php?action='.$action);$opts=[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>45];if($data!==null){$opts[CURLOPT_POST]=true;$opts[CURLOPT_POSTFIELDS]=Json::encode($data);$opts[CURLOPT_HTTPHEADER]=['Content-Type: application/json','X-CSRF-Token: '.($csrf??'')];}curl_setopt_array($ch,$opts);$body=curl_exec($ch);if($body===false)throw new RuntimeException(curl_error($ch));$status=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);return [$status,Json::decode($body)];}
function checkHistory(bool $b,string $message):void{if(!$b)throw new RuntimeException($message);echo "OK $message\n";}
try{
    $env=getenv();$env['RTC_TEST_HISTORY_DATABASE']=$name;
    $process=proc_open([PHP_BINARY,'-S',$address,'-t',ROOT,ROOT.'/tests/server-router.php'],[['pipe','r'],['file',ROOT.'/storage/persistent-http-test.log','a'],['file',ROOT.'/storage/persistent-http-test.log','a']],$pipes,ROOT,$env,['create_no_window'=>true]);
    if(!is_resource($process))throw new RuntimeException('Não foi possível iniciar servidor HTTP de teste.');fclose($pipes[0]);
    $started=false;for($i=0;$i<40;$i++){if(!proc_get_status($process)['running'])throw new RuntimeException('Servidor de teste não iniciou na porta reservada.');try{[$status,$init]=requestHistory('init');if($status===200){$started=true;break;}}catch(Throwable){}usleep(100000);}if(!$started)throw new RuntimeException('Servidor HTTP de teste indisponível.');

    $csrf=$init['csrf'];
    function uploadBatch(string|CURLStringFile $path,string $action='batch-import',?string $token=null,string $duplicateAction='repeat',string $replaceId=''):array{global $base,$cookie,$csrf;$ch=curl_init($base.'api/index.php?action='.$action);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>45,CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['X-CSRF-Token: '.($token??$csrf)],CURLOPT_POSTFIELDS=>['file'=>is_string($path)?new CURLFile($path):$path,'duplicateAction'=>$duplicateAction,'replaceId'=>$replaceId]]);$raw=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);return [$code,Json::decode($raw)];}
    [$status,$singleSimp]=uploadBatch(ROOT.'/samples/exemplo-cte-simplificado.xml','import-xml');checkHistory($status===200&&$singleSimp['document']['operation']['model']==='97'&&count($singleSimp['document']['items'])===2,'Upload individual HTTP aceita CT-e Simplificado');
    // O banco de teste é descartável; conferir reconsulta após limpar/desativar histórico sem alterar a sessão.
    $example=(new Rtc\Services\XmlImportService())->import(file_get_contents(ROOT.'/samples/exemplo-nfe.xml'));$fixture=['document'=>$example,'processedAt'=>date(DATE_ATOM),'totals'=>['calculated'=>1,'complete'=>true]];$hist=new Rtc\Services\PersistentHistory($admin);$old=$hist->save($fixture)['id'];
    [$status,$stale]=uploadBatch(ROOT.'/samples/exemplo-nfe.xml');checkHistory($status===200&&(int)$stale['historyDuplicates']===1,'Duplicidade real do histórico identificada na importação');
    $hist->deactivate([$old]);[$status,$afterDisable]=requestHistory('batch-list');$row=array_values(array_filter($afterDisable['records'],fn($r)=>$r['id']===$stale['id']))[0];checkHistory((int)$row['historyDuplicates']===0&&(int)$row['duplicates']===0,'Desativação no banco remove aviso anterior sem limpar sessão');
    [$status,$same]=uploadBatch(ROOT.'/samples/exemplo-nfe.xml');[$status,$afterRepeat]=requestHistory('batch-list');$row=array_values(array_filter($afterRepeat['records'],fn($r)=>$r['id']===$same['id']))[0];checkHistory((int)$row['historyDuplicates']===0&&(int)$row['batchDuplicates']===1,'Repetição no lote identificada separadamente do histórico vazio');
    requestHistory('batch-clear',[],$csrf);$admin->exec('DELETE FROM calculos');
    [$status,$single]=uploadBatch(ROOT.'/samples/exemplo-nfe.xml','import-xml');checkHistory($status===200,'Importação individual continua disponível');$fingerprint=Rtc\Services\Document::fingerprint($single['document']);
    $ids=[];foreach(['nfe'=>'55','nfce'=>'65','nfse'=>'91','cte'=>'57','cte-simplificado'=>'97','bpe'=>'63','nf3e'=>'66'] as $file=>$model){[$status,$r]=uploadBatch(ROOT.'/samples/exemplo-'.$file.'.xml');checkHistory($status===200&&$r['model']===$model,'Lote aceita modelo '.$model);$ids[$file]=$r['id'];}
    [$status,$list]=requestHistory('batch-list');$byId=array_column($list['records'],null,'id');
    checkHistory(!isset($byId[$ids['nfse']]['addresses']['recipient'])&&!isset($byId[$ids['nfce']]['addresses']['recipient']),'XML sem endereço do tomador ou destinatário não oferece essa origem');
    checkHistory(($byId[$ids['cte']]['addresses']['recipient']['city']??null)==='3548500'&&!isset($byId[$ids['cte-simplificado']]['addresses']['recipient']),'Grupo oferece o destinatário do CT-e e mantém seleção manual para Simplificado sem destinatário');
    $nfse=file_get_contents(ROOT.'/samples/exemplo-nfse.xml');
    $withTaker=str_replace('</prest>','</prest><toma><CNPJ>00000000000000</CNPJ><xNome>TOMADOR FICTICIO</xNome><end><endNac><cMun>4314902</cMun><CEP>00000000</CEP></endNac></end></toma>',$nfse);
    $withTaker=str_replace('<IBSCBS><cIndOp>','<IBSCBS><indDest>0</indDest><cIndOp>',$withTaker);
    [$status,$taker]=uploadBatch(new CURLStringFile($withTaker,'com-tomador.xml','application/xml'));
    checkHistory($status===200&&($taker['addresses']['recipient']??null)===['uf'=>'RS','city'=>'4314902','name'=>''],'Endereço nacional do tomador da NFS-e usa a UF do código IBGE');
    requestHistory('batch-remove',['id'=>$taker['id']],$csrf);
    $distinct=str_replace('</toma>','</toma><dest><end><endNac><cMun>3548500</cMun></endNac></end></dest>',str_replace('<indDest>0</indDest>','<indDest>1</indDest>',$withTaker));
    [$status,$nfseDestination]=uploadBatch(new CURLStringFile($distinct,'destinatario-distinto.xml','application/xml'));
    checkHistory($status===200&&($nfseDestination['addresses']['recipient']['city']??null)==='3548500','NFS-e com destinatário distinto usa o endereço do destinatário');
    requestHistory('batch-remove',['id'=>$nfseDestination['id']],$csrf);
    [$status,$simp]=requestHistory('batch-open',['id'=>$ids['cte-simplificado']],$csrf);checkHistory($status===200&&count($simp['document']['items'])===2,'Lote abre CT-e Simplificado com duas prestações');
    $sd=$simp['document'];$sd['operation']=array_replace($sd['operation'],['cteContextConfirmed'=>true,'incidenceConfirmed'=>true,'incidenceUf'=>'SP','incidenceMunicipality'=>'3550308']);foreach($sd['items'] as &$si)$si['classificationState']='confirmada';unset($si);
    [$status]=requestHistory('batch-confirm',['id'=>$ids['cte-simplificado'],'document'=>$sd],$csrf);checkHistory($status===200,'Conferência Simplificado preserva tipo 97');
    [$status,$scalc]=requestHistory('batch-calculate',['id'=>$ids['cte-simplificado']],$csrf);checkHistory($status===200&&!$scalc['complete'],'Rejeição REAL do motor no Simplificado não vira cálculo completo');
    [$status]=requestHistory('batch-save',['id'=>$ids['cte-simplificado']],$csrf);checkHistory($status===422,'Simplificado rejeitado não é salvo como calculado');
    [$status]=requestHistory('batch-item',['id'=>$ids['cte-simplificado'],'item'=>'1','action'=>'duplicate'],$csrf);checkHistory($status===422,'Lote impede duplicação artificial de prestação Simplificado');
    $ch=curl_init($base.'api/index.php?action=batch-download-xml');curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>Json::encode(['id'=>$ids['cte-simplificado']]),CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-CSRF-Token: '.$csrf]]);$raw=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);checkHistory($code===200&&$raw===file_get_contents(ROOT.'/samples/exemplo-cte-simplificado.xml'),'Download Simplificado valida XSD e preserva bytes originais');
    [$status,$current]=requestHistory('init');checkHistory(Rtc\Services\Document::fingerprint($current['document'])===$fingerprint,'Lote não substitui simulação individual');
    [$status]=requestHistory('batch-calculate',['id'=>$ids['nfce']],$csrf);checkHistory($status===422,'Documento sem conferência não calcula');
    [$status]=requestHistory('batch-open',['id'=>$ids['nfce']]);checkHistory($status===403,'Ações de lote exigem CSRF');
    [$status,$opened]=requestHistory('batch-open',['id'=>$ids['nfce']],$csrf);checkHistory($status===200&&$opened['document']['operation']['model']==='65','Abre conferência do documento correto');
    [$status,$restored]=requestHistory('batch-close',[],$csrf);checkHistory($status===200&&Rtc\Services\Document::fingerprint($restored['document'])===$fingerprint,'Cancelar restaura simulação anterior');
    [$status,$opened]=requestHistory('batch-open',['id'=>$ids['nfce']],$csrf);$doc=$opened['document'];$doc['operation']=array_replace($doc['operation'],['factDate'=>'2026-12-11T10:00:00-03:00','incidenceUf'=>'SP','incidenceMunicipality'=>'3550308','incidenceConfirmed'=>true]);foreach($doc['items'] as &$item){$item['base']='200.00';$item['cst']='000';$item['cClassTrib']='000001';$item['classificationState']='confirmada';}unset($item);
    [$status,$restored]=requestHistory('batch-confirm',['id'=>$ids['nfce'],'document'=>$doc],$csrf);checkHistory($status===200&&Rtc\Services\Document::fingerprint($restored['document'])===$fingerprint,'Confirma e preserva contexto individual');
    [$status,$calc]=requestHistory('batch-calculate',['id'=>$ids['nfce']],$csrf);checkHistory($status===200&&$calc['complete']&&empty($calc['historyId'])&&(int)$admin->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===0,'Cálculo REAL do lote não grava histórico automaticamente');
    [$status]=requestHistory('batch-save',['id'=>$ids['bpe']],$csrf);checkHistory($status===422,'Salvar bloqueia documento sem cálculo completo');
    [$status,$saved]=requestHistory('batch-save',['id'=>$ids['nfce']],$csrf);checkHistory($status===200&&!empty($saved['id']),'Salvar explícito grava no banco isolado');
    [$status,$visible]=requestHistory('batch-list');checkHistory($status===200&&!in_array($ids['nfce'],array_column($visible['records'],'id'),true)&&count($visible['records'])===6,'Documento salvo sai da lista e demais documentos permanecem');
    [$status,$again]=requestHistory('batch-save',['id'=>$ids['nfce']],$csrf);checkHistory($status===200&&$saved['id']===$again['id']&&(int)$admin->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===1,'Salvar novamente não duplica histórico');

    [$status]=requestHistory('batch-selected',['ids'=>[$ids['bpe']]],$csrf);checkHistory($status===422,'Conferência selecionada rejeita documento não calculado');
    [$status,$pendingDetails]=requestHistory('batch-details',['id'=>$ids['bpe']],$csrf);checkHistory($status===200&&!$pendingDetails['calculation']['totals']['complete']&&$pendingDetails['calculation']['document']['operation']['model']==='63','Detalhes exibem documento pendente sem resultados calculados');
    [$status,$selected]=requestHistory('batch-selected',['ids'=>[$ids['nfce']]],$csrf);checkHistory($status===200&&count($selected['records'])===1&&$selected['records'][0]['id']===$ids['nfce'],'Conferência retorna somente documento calculado selecionado');
    [$status,$original]=requestHistory('batch-xml',['id'=>$ids['nfce']],$csrf);checkHistory($status===200&&$original['xml']===file_get_contents(ROOT.'/samples/exemplo-nfce.xml'),'Visualização mantém XML original sem alteração');
    $ch=curl_init($base.'api/index.php?action=batch-download-xml');curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>Json::encode(['id'=>$ids['nfce']]),CURLOPT_HTTPHEADER=>['Content-Type: application/json','X-CSRF-Token: '.$csrf]]);$raw=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);checkHistory($code===200&&$raw===file_get_contents(ROOT.'/samples/exemplo-nfce.xml'),'Download preserva bytes do original com XSD válido');
    [$status]=requestHistory('batch-selected',['ids'=>[$ids['nfce']]]);checkHistory($status===403,'Conferência selecionada exige CSRF');
    [$status,$details]=requestHistory('batch-details',['id'=>$ids['nfce']],$csrf);checkHistory($status===200&&$details['calculation']['totals']['complete'],'Detalhes mantêm resultado individual');
    [$status]=uploadBatch(ROOT.'/samples/exemplo-nfe.json');checkHistory($status===422,'Arquivo não XML não interrompe lote existente');
    [$status,$list]=requestHistory('batch-list');checkHistory(count($list['records'])===6,'Erro de arquivo preserva documentos não salvos');
    [$status,$current]=requestHistory('init');checkHistory(Rtc\Services\Document::fingerprint($current['document'])===$fingerprint,'Cálculo em lote preserva simulação individual');
    [$status,$opened]=requestHistory('batch-open',['id'=>$ids['bpe']],$csrf);$doc=$opened['document'];$doc['operation']=array_replace($doc['operation'],['bpeContextConfirmed'=>true,'incidenceUf'=>'SP','incidenceMunicipality'=>'3550308','incidenceConfirmed'=>true]);$doc['items'][0]['classificationState']='confirmada';
    [$status]=requestHistory('batch-confirm',['id'=>$ids['bpe'],'document'=>$doc],$csrf);checkHistory($status===200,'Conferência BP-e mantém contexto separado da NFC-e');
    $admin->exec('RENAME TABLE calculos TO calculos_indisponivel');try{[$status,$r]=requestHistory('batch-calculate',['id'=>$ids['bpe']],$csrf);checkHistory($status===200&&$r['complete']&&empty($r['historyId']),'Cálculo independe de gravação no banco');[$status]=requestHistory('batch-save',['id'=>$ids['bpe']],$csrf);checkHistory($status!==200,'Falha do banco não confirma salvamento');}finally{$admin->exec('RENAME TABLE calculos_indisponivel TO calculos');}
    [$status]=requestHistory('batch-item',['id'=>$ids['nfce'],'item'=>'1','action'=>'duplicate'],$csrf);checkHistory($status===200,'Duplicar item abre pendência de cálculo');
    [$status]=requestHistory('batch-save',['id'=>$ids['nfce']],$csrf);checkHistory($status===422,'Alteração exige recalcular antes de salvar');
    [$status,$selected]=requestHistory('batch-selected',['ids'=>[$ids['nfce']]],$csrf);checkHistory($status===200&&count($selected['records'][0]['calculation']['document']['items'])===3,'Documento editado permanece acessível na conferência');
    $copied=$selected['records'][0]['calculation'];
    checkHistory(array_column($copied['document']['items'],'number')===['1','3','2']&&(int)$copied['totals']['calculated']===2,'Cópia fica após a origem, sem valores herdados e com demais resultados preservados');
    $local=['source'=>'manual','uf'=>'RS','city'=>'4314902','confirmed'=>false];
    $edit=['id'=>$ids['nfce'],'item'=>'3','incidence'=>$local,'confirmClassification'=>true];
    [$status]=requestHistory('batch-item-incidence',$edit,$csrf);checkHistory($status===422,'Edição do item exige confirmação do local');
    $edit['incidence']['confirmed']=true;
    [$status]=requestHistory('batch-item-incidence',$edit);checkHistory($status===403,'Edição de incidência exige CSRF');
    [$status,$edited]=requestHistory('batch-item-incidence',$edit,$csrf);checkHistory($status===200&&(int)$edited['totals']['calculated']===2,'Editar cópia preserva os cálculos anteriores');
    [$status,$calculatedCopy]=requestHistory('batch-item',['id'=>$ids['nfce'],'item'=>'3','action'=>'calculate'],$csrf);
    [$detailStatus,$details]=requestHistory('batch-details',['id'=>$ids['nfce']],$csrf);$calc=$details['calculation'];
    checkHistory($status===200&&$calculatedCopy['complete']&&$detailStatus===200&&(string)$calc['payload']['municipio']==='4314902'&&$calc['document']['operation']['incidenceMunicipality']==='3550308','Motor usa o município confirmado da cópia por item');
    [$status]=requestHistory('batch-item-incidence',array_replace($edit,['item'=>'1','incidence'=>['source'=>'manual','uf'=>'SP','city'=>'3509502','confirmed'=>true]]),$csrf);checkHistory($status===200,'Incidência de outro item pode ser conferida separadamente');
    [$status,$all]=requestHistory('batch-calculate',['id'=>$ids['nfce']],$csrf);
    [$detailStatus,$details]=requestHistory('batch-details',['id'=>$ids['nfce']],$csrf);
    $cities=array_map(fn($execution)=>(string)$execution['payload']['municipio'],array_values($details['calculation']['executions']));sort($cities);
    checkHistory($status===200&&$all['complete']&&$detailStatus===200&&$cities===['3509502','3550308','4314902'],'Calcular todos reúne respostas oficiais de localidades distintas');
    $general=['id'=>$ids['nfce'],'incidence'=>['source'=>'manual','uf'=>'SP','city'=>'3509502','confirmed'=>true],'confirmClassification'=>true];
    [$status]=requestHistory('batch-document-incidence',$general);checkHistory($status===403,'Edição geral exige CSRF');
    [$status]=requestHistory('batch-document-incidence',array_replace($general,['id'=>$ids['bpe']]),$csrf);checkHistory($status===422,'Edição geral exige vários itens');
    [$status]=requestHistory('batch-document-incidence',array_replace_recursive($general,['incidence'=>['source'=>'recipient']]),$csrf);checkHistory($status===422,'Edição rejeita endereço ausente no XML');
    [$status]=requestHistory('batch-document-incidence',array_replace_recursive($general,['incidence'=>['uf'=>'RS']]),$csrf);checkHistory($status===422,'Edição rejeita UF incompatível com o município');
    [$status,$changed]=requestHistory('batch-document-incidence',$general,$csrf);
    [$selectionStatus,$selection]=requestHistory('batch-selected',['ids'=>[$ids['nfce']]],$csrf);
    $editedRecord=$selection['records'][0];$editedDoc=$editedRecord['calculation']['document'];
    checkHistory($status===200&&!$changed['complete']&&$selectionStatus===200&&$editedRecord['generalEdited']&&$editedDoc['operation']['incidenceMunicipality']==='3509502'&&!array_column($editedDoc['items'],'batchIncidence'),'Edição geral define um local comum, substitui exceções e exige novo cálculo');
    [$status]=requestHistory('batch-save',['id'=>$ids['nfce']],$csrf);checkHistory($status===422,'Edição geral bloqueia salvamento antes do novo cálculo');
    [$status,$all]=requestHistory('batch-calculate',['id'=>$ids['nfce']],$csrf);[$detailStatus,$details]=requestHistory('batch-details',['id'=>$ids['nfce']],$csrf);
    checkHistory($status===200&&$all['complete']&&$detailStatus===200&&(string)$details['calculation']['payload']['municipio']==='3509502'&&count($details['calculation']['payload']['itens']??[])===3,'Motor real recalcula todos os itens no local comum em uma chamada');
    [$status]=requestHistory('batch-item',['id'=>$ids['nfce'],'item'=>'3','action'=>'delete'],$csrf);checkHistory($status===200,'Excluir item preserva XML original');
    [$status,$r]=requestHistory('batch-item',['id'=>$ids['nfce'],'item'=>'1','action'=>'calculate'],$csrf);checkHistory($status===200&&!$r['complete'],'Primeiro cálculo individual mantém demais itens pendentes');
    [$status,$r]=requestHistory('batch-item',['id'=>$ids['nfce'],'item'=>'2','action'=>'calculate'],$csrf);checkHistory($status===200&&$r['complete']&&empty($r['historyId']),'Segundo cálculo individual REAL preserva resultado do primeiro');
    checkHistory((int)$admin->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===1,'Editar e recalcular não alteram snapshot salvo');
    [$status,$opened]=requestHistory('batch-open',['id'=>$ids['nfce']],$csrf);$edited=$opened['document'];$edited['items'][0]['description']='ITEM EDITADO NA CONFERENCIA';
    [$status,$restored]=requestHistory('batch-draft',['id'=>$ids['nfce'],'document'=>$edited],$csrf);checkHistory($status===200&&Rtc\Services\Document::fingerprint($restored['document'])===$fingerprint,'Edição do lote restaura contexto individual');
    [$status,$selected]=requestHistory('batch-selected',['ids'=>[$ids['nfce']]],$csrf);checkHistory($status===200&&$selected['records'][0]['calculation']['document']['items'][0]['description']==='ITEM EDITADO NA CONFERENCIA'&&!$selected['records'][0]['calculation']['totals']['complete'],'Rascunho conserva edição e invalida valores antigos');
    [$status,$original]=requestHistory('batch-xml',['id'=>$ids['nfce']],$csrf);checkHistory($original['xml']===file_get_contents(ROOT.'/samples/exemplo-nfce.xml'),'Editar não modifica XML original');
    $savedCookie=$cookie;$cookie=tempnam(sys_get_temp_dir(),'rtc-batch-other-');try{[$status,$other]=requestHistory('init');[$status]=requestHistory('batch-open',['id'=>$ids['nfce']],$other['csrf']);checkHistory($status===422,'Outra sessão não acessa documento do lote');[$status]=requestHistory('batch-xml',['id'=>$ids['nfce']],$other['csrf']);checkHistory($status===422,'Outra sessão não lê XML original');}finally{unlink($cookie);$cookie=$savedCookie;}
    [$status]=requestHistory('batch-clear',[],$csrf);checkHistory($status===200&&(int)$admin->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===1,'Limpar lote preserva histórico permanente');

    [$status,$g1]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml');[$status,$g2]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml');[$status,$unrelated]=uploadBatch(ROOT.'/samples/exemplo-nfe.xml');
    $filter=['model'=>'63','source'=>'issuer','uf'=>'SP','city'=>'3550308'];
    [$status,$preview]=requestHistory('batch-group-preview',['filter'=>$filter],$csrf);checkHistory($status===200&&count($preview['documents'])===2,'Grupo seleciona só modelo/origem/UF/município correspondentes');
    [$status]=requestHistory('batch-group-calculate',['id'=>$g1['id'],'filter'=>$filter,'confirmed'=>false],$csrf);checkHistory($status===422,'Grupo exige confirmação expressa antes de calcular');
    [$status]=requestHistory('batch-group-calculate',['id'=>$unrelated['id'],'filter'=>$filter,'confirmed'=>true],$csrf);checkHistory($status===422,'Documento de outro tipo não entra no grupo');
    $badFilter=$filter;$badFilter['city']='3509502';[$status]=requestHistory('batch-group-calculate',['id'=>$g1['id'],'filter'=>$badFilter,'confirmed'=>true],$csrf);checkHistory($status===422,'Município diferente do XML não corresponde ao grupo');
    [$status,$gcalc]=requestHistory('batch-group-calculate',['id'=>$g1['id'],'filter'=>$filter,'confirmed'=>true],$csrf);checkHistory($status===200&&$gcalc['complete'],'Grupo calcula documento REAL após confirmação');
    [$status,$preview]=requestHistory('batch-group-preview',['filter'=>$filter],$csrf);checkHistory(count($preview['documents'])===1,'Documento concluído sai das opções pendentes');
    [$status,$gcalc]=requestHistory('batch-group-calculate',['id'=>$g2['id'],'filter'=>$filter,'confirmed'=>true],$csrf);checkHistory($status===200&&$gcalc['complete'],'Segundo documento do grupo preserva cálculo próprio');
    [$status,$preview]=requestHistory('batch-group-preview',['filter'=>$filter],$csrf);checkHistory($preview['documents']===[],'Grupo concluído não deixa documentos elegíveis');
    [$status,$list]=requestHistory('batch-list');$pending=array_values(array_filter($list['records'],fn($r)=>$r['id']===$unrelated['id']));checkHistory(count($pending)===1&&!$pending[0]['ready']&&!$pending[0]['complete'],'Outros grupos permanecem sem confirmação ou cálculo');
    [$status,$duplicate]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml','batch-import',null,'');checkHistory($status===200&&!empty($duplicate['duplicate'])&&count($duplicate['matches'])===2,'Reenvio detecta XML repetido e aguarda decisão sem inserir');
    $variant=ROOT.'/storage/test-batch-'.bin2hex(random_bytes(6)).'.xml';try{file_put_contents($variant,str_replace('exemplo','outro',file_get_contents(ROOT.'/samples/exemplo-bpe.xml'))."\n");[$status,$sameKey]=uploadBatch($variant,'batch-import',null,'');checkHistory($status===200&&!empty($sameKey['duplicate'])&&count($sameKey['matches'])===2,'Mesmo documento com outro nome e bytes diferentes é identificado pela chave');}finally{if(is_file($variant))unlink($variant);}
    [$status,$list]=requestHistory('batch-list');checkHistory(count($list['records'])===3,'Cancelar apenas arquivo mantém lote acumulado e cálculos');
    [$status]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml','batch-import',null,'replace',$unrelated['id']);checkHistory($status===422,'Substituição rejeita documento que não corresponde à chave');
    [$status]=requestHistory('batch-open',['id'=>$g2['id']],$csrf);[$status]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml','batch-import',null,'replace',$g2['id']);checkHistory($status===422,'Não substitui documento com conferência aberta');requestHistory('batch-close',[],$csrf);
    [$status,$replacement]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml','batch-import',null,'replace',$g2['id']);checkHistory($status===200&&$replacement['id']!==$g2['id']&&!$replacement['complete']&&!$replacement['ready'],'Substituir descarta somente cálculo e conferência do alvo');
    [$status,$list]=requestHistory('batch-list');checkHistory(count($list['records'])===3&&count(array_filter($list['records'],fn($r)=>$r['id']===$g1['id']&&$r['complete']))===1,'Substituição mantém demais documentos e resultados');
    [$status,$repeated]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml');checkHistory($status===200&&!empty($repeated['id']),'Adicionar novamente cria outra ocorrência explicitamente');
    [$status]=requestHistory('batch-clear',[],$csrf);
    for($i=0;$i<100;$i++){[$status]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml');if($status!==200)throw new RuntimeException('Falha no limite de teste');}
    [$status]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml');checkHistory($status===422,'Limite de cem documentos imposto no servidor');
    [$status,$duplicate]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml','batch-import',null,'');checkHistory($status===200&&!empty($duplicate['duplicate']),'Lote cheio ainda permite decidir sobre XML repetido');
    [$status]=uploadBatch(ROOT.'/samples/exemplo-bpe.xml','batch-import',null,'replace',$duplicate['matches'][99]['id']);checkHistory($status===200,'Substituir funciona no limite de cem documentos');
    echo "Fluxo HTTP de lote com banco isolado aprovado.\n";
}finally{
    if(is_resource($process)){proc_terminate($process);proc_close($process);}
    if(is_file($cookie))unlink($cookie);
    // Only the freshly generated and verified disposable test database is dropped.
    $admin->exec('DROP DATABASE `'.$name.'`');
}
