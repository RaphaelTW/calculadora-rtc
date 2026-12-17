<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Helpers\{Decimal,Json};
final class Document {
    public static function blank(): array {return ['schemaVersion'=>'1.0','operation'=>['regime'=>'regular','model'=>'55','number'=>'','series'=>'','factDate'=>'','incidenceUf'=>'','incidenceMunicipality'=>'','incidenceConfirmed'=>false,'apiExtra'=>[]],'issuer'=>[],'recipient'=>[],'items'=>[],'sourceTotals'=>[],'warnings'=>[]];}
    public static function newSimulation(): array {
        $document=self::blank();
        $document['operation']['factDate']=(new \DateTimeImmutable('now',new \DateTimeZone('America/Sao_Paulo')))->format(DATE_ATOM);
        return $document;
    }
    public static function normalize(array $d): array {
        if(($d['schemaVersion']??'')!=='1.0') throw new \InvalidArgumentException('schemaVersion deve ser 1.0.');
        $out=self::blank();
        foreach(['operation','issuer','recipient','sourceTotals'] as $key){if(isset($d[$key])&&!is_array($d[$key]))throw new \InvalidArgumentException($key.': objeto esperado.');$out[$key]=array_replace($out[$key],$d[$key]??[]);}
        if(!in_array($out['operation']['regime'],['regular','simples'],true)) throw new \InvalidArgumentException('Regime inválido.');
        if(!in_array((string)$out['operation']['model'],['55','57','63','65','66','91','97'],true)) throw new \InvalidArgumentException('Tipos suportados: NF-e 55, NFC-e 65, BP-e 63, CT-e 57, CT-e Simplificado (97 no motor), NF3e 66 e NFS-e nacional (91).');
        if(isset($out['operation']['nfse'])&&!is_array($out['operation']['nfse']))throw new \InvalidArgumentException('Contexto NFS-e deve ser objeto.');
        if((string)$out['operation']['model']==='66'&&$out['operation']['regime']!=='regular')throw new \InvalidArgumentException('NF3e: motor Simples atual não suporta documento 66 (VSN-015). Use o contexto Regular quando fiscalmente aplicável.');
        $items=$d['items']??[];
        if(!is_array($items)||!array_is_list($items)||count($items)>Settings::get()['max_items'])throw new \InvalidArgumentException('Lista de itens inválida ou excede limite configurado.');
        if(in_array((string)$out['operation']['model'],['57','63','91'],true)&&count($items)>1)throw new \InvalidArgumentException('Documento de serviço permite somente um serviço agregado.');
        $ids=[];
        foreach($items as $index=>$item){
            if(!is_array($item))throw new \InvalidArgumentException('Item inválido.');
            $n=(string)($item['number']??($index+1));
            if(!ctype_digit($n)||(int)$n<1||isset($ids[$n]))throw new \InvalidArgumentException('Numeração de itens inválida ou duplicada.');$ids[$n]=true;
            $item['number']=$n;
            foreach(['quantity','unitPrice','productValue','freight','insurance','discount','other','base','selectiveValue'] as $key) if(isset($item[$key])&&$item[$key]!==''){
                $item[$key]=Decimal::valid($item[$key]); if(bccomp($item[$key],'0',16)<0)throw new \InvalidArgumentException('Item '.$n.': valor negativo em '.$key);
            }
            foreach(['apiExtra','components','nfse'] as $k) if(isset($item[$k])&&!is_array($item[$k])) throw new \InvalidArgumentException('Item '.$n.': '.$k.' deve ser objeto.');
            unset($item['result'],$item['comparison'],$item['error'],$item['trace'],$item['status'],$item['values'],$item['executionId']);
            $item['classificationState']=$item['classificationState']??'pendente';
            $out['items'][]=$item;
        }
        return $out;
    }
    public static function fingerprint(array $d): string {return hash('sha256',Json::encode(self::normalize($d)));}
    public static function export(array $d): array {
        foreach(['issuer','recipient','sourceTotals'] as $key)if(empty($d[$key]))$d[$key]=new \stdClass();
        if(empty($d['operation']['apiExtra']))$d['operation']['apiExtra']=new \stdClass();
        foreach($d['items'] as &$it)foreach(['apiExtra','components','originalTaxes'] as $key)if(isset($it[$key])&&$it[$key]===[])$it[$key]=new \stdClass();unset($it);
        return $d;
    }
}
