<?php
require __DIR__.'/../src/bootstrap.php';
use Rtc\Helpers\{Json,Decimal};
assert_options(ASSERT_EXCEPTION,1);
function check(bool $ok,string $message): void {if(!$ok)throw new RuntimeException($message);echo "OK $message\n";}
check(Json::decode('{"a":0.1000000000000001,"s":"123","b":1e-2}')===['a'=>'0.1000000000000001','s'=>'123','b'=>'0.01'],'JSON exato e expoentes');
check(Decimal::sum(['0.1','0.2'])==='0.3','BCMath exato');
foreach(['regular','simples'] as $reg) {$c=new Rtc\Api\RtcClient($reg);$v=$c->version();check(isset($v['versaoApp']),'versão real '.$reg.' '.$v['versaoApp']);}
