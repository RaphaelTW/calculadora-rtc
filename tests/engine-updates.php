<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Services\EngineUpdates;
$count=0;function checkUpdates(bool $b,string $m):void{global $count;if(!$b)throw new RuntimeException($m);echo "OK $m\n";$count++;}
foreach([['1.7.3-a','1.8.0-b','newer'],['1.9.0-a','1.10.0-b','newer'],['1.7.3-a','1.7.3-a','same'],['1.7.3-a','1.7.3-b','different_revision'],['1.8.0-a','1.7.0-b','local_ahead'],[null,'1.8.0','unknown'],['invalido','1.8.0','unknown']] as [$a,$b,$expected])checkUpdates(EngineUpdates::compare($a,$b)===$expected,'Comparação '.$expected);
$file=ROOT.'/storage/update-test-'.bin2hex(random_bytes(8)).'.json';$calls=0;$fetch=function($regime)use(&$calls){$calls++;return ['versaoApp'=>$regime==='regular'?'1.8.0-abc':'1.1.0-def'];};
try{$service=new EngineUpdates($fetch,$file);$first=$service->check();checkUpdates($first['ok']&&$calls===2,'Consulta somente os dois metadados');$second=$service->check();checkUpdates($calls===2&&$second===$first,'Cache evita consultas repetidas');
file_put_contents($file,json_encode(['attemptedAt'=>time()-21601,'engines'=>[],'ok'=>true]));$service->check();checkUpdates($calls===4,'Cache expirado consulta novamente');
unlink($file);$bad=new EngineUpdates(static function(){throw new RuntimeException('Timeout simulado');},$file);$out=$bad->check();checkUpdates(!$out['ok']&&!$out['engines']['regular']['available']&&!$out['engines']['simples']['available'],'Falha não vira versão atualizada nem atual');
unlink($file);$bad=new EngineUpdates(static fn()=>['versaoApp'=>'<script>'], $file);checkUpdates(!$bad->check()['ok'],'Resposta malformada bloqueada');
}finally{if(is_file($file))unlink($file);}
echo "$count verificações de atualização passaram; fontes simuladas identificadas.\n";
