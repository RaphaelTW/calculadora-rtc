<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\{PersistentHistory,JsonImportService,CalculationService};
$cfg=is_file(ROOT.'/config/history.local.php')?require ROOT.'/config/history.local.php':[];$dbName=$cfg['history_db_name']??'calculadora_rtc';if(!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$dbName))throw new RuntimeException('Nome inválido.');
$db=new PDO('mysql:host=127.0.0.1;dbname='.$dbName.';charset=utf8mb4',(string)($cfg['history_db_user']??'root'),(string)($cfg['history_db_password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false]);
// Temporary table exists only on this test connection and shadows the real table.
$db->exec('CREATE TEMPORARY TABLE calculos (id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, documento_hash CHAR(64) NULL, calculado_em DATETIME(6) NOT NULL, ativo TINYINT NOT NULL, desativado_em DATETIME(6) NULL, resultado_json LONGTEXT NOT NULL) ENGINE=InnoDB');
$count=0;function ok(bool $value,string $message):void{global $count;if(!$value)throw new RuntimeException($message);$count++;echo "OK $message\n";}
$d=(new JsonImportService())->import(file_get_contents(ROOT.'/samples/exemplo-nfe.json'));$d['operation']['accessKey']=str_repeat('1',44);$d['operation']['number']='123';$d['operation']['series']='1';$d['issuer']['CNPJ']='12345678000195';$d['issuer']['xNome']='EMPRESA FICTICIA';$d['operation']['incidenceConfirmed']=true;foreach($d['items'] as &$it)$it['classificationState']='confirmada';unset($it);
$result=(new CalculationService())->calculate($d);$history=new PersistentHistory($db);$id=$history->save($result)['id'];
ok($id==='1','Primeiro ID gerado pelo banco em string decimal');
ok(count($history->list())===1&&$history->get($id)['document']['issuer']['CNPJ']==='12345678000195','MySQL temporário preserva resultado completo e emitente');
ok(count($history->duplicates($d))===1,'Mesma chave de acesso detectada');
foreach(['series','number','model'] as $field){$different=$d;$different['operation'][$field].='2';ok(count($history->duplicates($different))===1,'Alterar '.$field.' não muda a identidade pela chave');}
$different=$d;$different['issuer']['CNPJ']='00000000000000';ok(count($history->duplicates($different))===1,'Emitente não substitui a chave para identificar duplicidade');
$different=$d;$different['operation']['accessKey']=str_repeat('2',44);ok($history->duplicates($different)===[],'Mesmos número e emitente com outra chave não são duplicados');
$different=$d;$different['operation']['accessKey']='';ok($history->duplicates($different)===[],'Chave ausente não gera duplicidade presumida');$different['operation']['accessKey']='123';ok($history->duplicates($different)===[],'Chave incompleta não gera duplicidade presumida');
$db->prepare('UPDATE calculos SET documento_hash=? WHERE id=?')->execute([str_repeat('a',64),$id]);ok(count($history->duplicates($d))===1,'Registros anteriores continuam identificados sem reescrever dados');
$mixed=$d;$mixed['operation']['accessKey']='NFSe'.str_repeat('a',44);$mixedResult=$result;$mixedResult['document']=$mixed;$mixedId=$history->save($mixedResult)['id'];$upper=$mixed;$upper['operation']['accessKey']=strtoupper($mixed['operation']['accessKey']);ok(count($history->duplicates($upper))===1&&$history->duplicates($upper)[0]['accessKey']===$mixed['operation']['accessKey'],'Busca ignora caixa e mantém chave original para cópia');ok($mixedId==='2','Segundo ID sequencial sem reutilização');$history->deactivate([$mixedId]);
$item=$history->list()[0];ok($item['engine']===$result['engine']['versaoApp']&&$item['ibsCbs']===$result['totals']['ibsCbs'],'Versão do motor e totais reais preservados sem float');
try{$history->deactivate([$id,'18446744073709551615']);throw new RuntimeException('Lote inválido deveria falhar');}catch(InvalidArgumentException){ok(count($history->list())===1,'Lote inválido não desativa parcialmente');}
ok($history->deactivate([$id])===1&&$history->list()===[]&&$history->duplicates($d)===[],'Exclusão lógica oculta registro e libera identidade ativa');
ok((int)$db->query('SELECT COUNT(*) FROM calculos WHERE ativo=1')->fetchColumn()===0&&(int)$db->query('SELECT COUNT(*) FROM calculos')->fetchColumn()===2,'Registro desativado permanece no MySQL com ativo=0');
try{$history->get($id);throw new RuntimeException('Detalhe desativado deveria falhar');}catch(InvalidArgumentException){ok(true,'Detalhes de registro desativado não aparecem no histórico ativo');}
$failed=$result;$failed['totals']['calculated']=0;ok($history->save($failed)===null,'Falha sem itens calculados não gera histórico permanente');
for($i=1;$i<=23;$i++){$paged=$result;$paged['document']['operation']['number']=(string)$i;$paged['document']['issuer']['xNome']=$i===1?'EMITENTE ÚNICO':'OUTRO EMITENTE';$history->save($paged);}
$first=$history->page();$second=$history->page(2);$last=$history->page(3);ok($first['total']===23&&count($first['records'])===10&&count($second['records'])===10&&count($last['records'])===3,'Paginação SQL retorna 10, 10 e 3 resultados');
ok($first['records'][0]['number']==='23'&&$last['records'][2]['number']==='1','Ordenação estável traz últimos registros primeiro');
ok($history->page(1,'emitente unico')['total']===1,'Busca com acentos consulta registros além da primeira página');
ok($history->page(99)['page']===3,'Página excedente é ajustada após exclusões');
ok($history->page(1,'NF-e 23')['total']===1,'Busca por sigla e número usa parâmetros no banco');
foreach([[-1,'','',''],[1,'','2026-13-01',''],[1,'','2026-12-20','2026-12-01']] as $args){try{$history->page(...$args);throw new RuntimeException('Filtro deveria falhar');}catch(InvalidArgumentException){ok(true,'Paginação rejeita página ou data inválida');}}
ok($first['records'][0]['occurrence']==='23'&&$last['records'][2]['occurrence']==='1'&&$first['records'][0]['occurrenceCount']==='23','Ordinal global vai do mais antigo (1) ao mais recente (23), mesmo entre páginas');
$filtered=$history->page(1,'NF-e 23');ok($filtered['records'][0]['occurrence']==='23'&&$filtered['records'][0]['occurrenceCount']==='23','Busca não reinicia a numeração da mesma chave');
$oldest=$last['records'][2]['id'];$db->prepare('UPDATE calculos SET calculado_em=? WHERE id=?')->execute(['2030-01-01 00:00:00',$oldest]);$reordered=$history->page();ok($reordered['records'][0]['id']===$oldest&&$reordered['records'][0]['occurrence']==='23','Data do cálculo define sequência; ID desempata horários iguais');
$single=$result;$single['document']['operation']['accessKey']=str_repeat('9',44);$history->save($single);$one=$history->page(1,str_repeat('9',44))['records'][0];ok($one['occurrence']==='1'&&$one['occurrenceCount']==='1','Outra chave permanece documento único sem sufixo');
$empty=$result;$empty['document']['operation']['accessKey']='';$history->save($empty);$history->save($empty);$withoutKey=array_filter($history->list(),fn($r)=>$r['accessKey']===null);ok(count($withoutKey)===2&&count(array_filter($withoutKey,fn($r)=>$r['occurrenceCount']==='1'))===2,'Chaves ausentes não são numeradas como duplicatas');
$summary=$history->dashboardSummary();ok($summary['total']==='26'&&$summary['today']==='25','Resumo conta apenas registros ativos e usa o dia de Brasília, sem considerar resultado futuro');
echo "$count verificações MySQL em tabela temporária passaram.\n";
