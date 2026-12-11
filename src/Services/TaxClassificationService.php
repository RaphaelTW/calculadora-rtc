<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Api\{RtcClient,Contract};
use Rtc\Helpers\Json;
final class TaxClassificationService {
    public function query(string $regime,string $path,array $params,bool $refresh=false): array {
        if(!str_starts_with($path,'/calculadora/dados-abertos/')&&!str_starts_with($path,'/calculadora/simples-nacional/atividades'))throw new \InvalidArgumentException('Consulta fora dos catálogos permitidos.');
        $c=new RtcClient($regime);$c->contract->endpoint('GET',$path);$version=$c->version();
        $key=hash('sha256',Json::encode([$regime,Settings::get()[$regime.'_url'],Settings::datasetReference(),$version,$path,$params]));$file=ROOT.'/storage/catalog-'.$key.'.json';
        if(!$refresh && is_file($file)){$data=Json::decode(file_get_contents($file));$data['cached']=true;return $data;}
        $r=['data'=>$c->request('GET',$path,null,$params),'engine'=>$version,'retrievedAt'=>date(DATE_ATOM),'parameters'=>$params,'cached'=>false];
        file_put_contents($file,Json::encode($r),LOCK_EX);return $r;
    }
}
