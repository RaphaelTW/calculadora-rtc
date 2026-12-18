<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Helpers\{Decimal,Json};
final class Document {
    private const IBGE_UFS=[11=>'RO',12=>'AC',13=>'AM',14=>'RR',15=>'PA',16=>'AP',17=>'TO',21=>'MA',22=>'PI',23=>'CE',24=>'RN',25=>'PB',26=>'PE',27=>'AL',28=>'SE',29=>'BA',31=>'MG',32=>'ES',33=>'RJ',35=>'SP',41=>'PR',42=>'SC',43=>'RS',50=>'MS',51=>'MT',52=>'GO',53=>'DF'];
    public static function ufFromMunicipality(mixed $code):?string {
        return is_string($code)&&preg_match('/^\d{7}$/D',$code)?(self::IBGE_UFS[(int)substr($code,0,2)]??null):null;
    }
    public static function destinationAddress(array $doc):array {
        $op=$doc['operation'];
        if(isset($op['destinationAddress']))return $op['destinationAddress'];
        $model=(string)$op['model'];
        if(in_array($model,['63','91','97'],true)||($model==='57'&&($op['cte']['ide']['toma3']['toma']??null)!=='3'))return [];
        return $doc['recipient']['enderDest']??[];
    }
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
        if(isset($out['operation']['destinationAddress'])&&!is_array($out['operation']['destinationAddress']))throw new \InvalidArgumentException('Endereço do destinatário deve ser um objeto.');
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
            if(isset($item['batchIncidence'])){
                $local=$item['batchIncidence'];
                if(!is_array($local)||!in_array($local['source']??null,['issuer','recipient','manual'],true)
                    ||!is_string($local['uf']??null)||!preg_match('/^[A-Z]{2}$/D',$local['uf'])
                    ||!is_string($local['city']??null)||!preg_match('/^\d{7}$/D',$local['city'])
                    ||($local['confirmed']??false)!==true)throw new \InvalidArgumentException('Confira o local de incidência do item '.$n.'.');
                $item['batchIncidence']=array_intersect_key($local,array_flip(['source','uf','city','confirmed']));
            }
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
