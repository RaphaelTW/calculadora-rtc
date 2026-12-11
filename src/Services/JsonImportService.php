<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Helpers\Json;
final class JsonImportService {
    public function import(string $json): array {
        $d=Json::decode($json);
        if(!is_array($d))throw new \InvalidArgumentException('JSON deve conter um objeto.');
        if(isset($d['schemaVersion']))return Document::normalize($d);
        if(isset($d['itens'],$d['versao'])) {
            $out=Document::blank();$simple=isset($d['data'])&&!isset($d['dhFatoGerador']);
            $out['operation']=array_replace($out['operation'],['regime'=>$simple?'simples':'regular','factDate'=>$d['dhFatoGerador']??$d['dataHoraEmissao']??$d['data']??'','incidenceUf'=>$d['uf']??'','incidenceMunicipality'=>$d['municipio']??'','crt'=>$d['CRT']??'']);
            $op=$d;unset($op['itens'],$op['dhFatoGerador'],$op['data'],$op['municipio'],$op['uf'],$op['CRT'],$op['tpDoc']);$out['operation']['apiExtra']=$op;
            foreach($d['itens'] as $it){$item=['number'=>$it['numero']??'','cst'=>$it['cst']??'','cClassTrib'=>$it['cClassTrib']??'','base'=>$it['baseCalculo']??null,'baseMode'=>'manual','ncm'=>$it['ncm']??'','nbs'=>$it['nbs']??'','quantity'=>$it['quantidade']??null,'unit'=>$it['unidade']??'','activity'=>$it['cAtivSN']??'','selectiveValue'=>$it['valorImpostoSeletivo']??null,'classificationState'=>'importada'];$extra=$it;foreach(['numero','cst','cClassTrib','baseCalculo','ncm','nbs','quantidade','unidade','cAtivSN','valorImpostoSeletivo'] as $k)unset($extra[$k]);$item['apiExtra']=$extra;$out['items'][]=$item;}
            return Document::normalize($out);
        }
        $nfe=$d['nfeProc']['NFe']??$d['NFe']??null;
        if(is_array($nfe)&&isset($nfe['infNFe'])) {
            $dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(XmlImportService::NS,'NFe');$dom->appendChild($root);
            $this->elements($dom,$root,$nfe);return (new XmlImportService())->import($dom->saveXML());
        }
        throw new \InvalidArgumentException('Formato não reconhecido. Esperado schemaVersion 1.0; NFe.infNFe ou nfeProc.NFe.infNFe (atributos em @attributes); ou payload oficial versao/itens. Chaves recebidas: '.implode(', ',array_slice(array_keys($d),0,20)));
    }
    private function elements(\DOMDocument $dom,\DOMElement $parent,array $data): void {
        foreach($data as $key=>$val){
            if($key==='@attributes'){foreach($val as $a=>$v){if(!preg_match('/^[A-Za-z][A-Za-z0-9]*$/D',$a))throw new \InvalidArgumentException('Atributo inválido.');$parent->setAttribute($a,(string)$v);}continue;}
            if(!preg_match('/^[A-Za-z][A-Za-z0-9]*$/D',(string)$key))throw new \InvalidArgumentException('Tag JSON NF-e inválida.');
            $list=is_array($val)&&array_is_list($val)?$val:[$val];
            foreach($list as $entry){$el=$dom->createElementNS(XmlImportService::NS,$key);$parent->appendChild($el);if(is_array($entry))$this->elements($dom,$el,$entry);elseif($entry!==null)$el->appendChild($dom->createTextNode((string)$entry));}
        }
    }
}
