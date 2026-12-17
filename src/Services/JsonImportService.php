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
            $out['operation']['model']=(string)($d['tpDoc']??'55');
            if($out['operation']['model']==='91'){foreach(['opSimpNac','regApIBSCBSSN','regApTribSN'] as $key)if(isset($d[$key]))$out['operation']['nfse'][$key]=$d[$key];$out['operation']['nfseContextConfirmed']=false;}
            $op=$d;unset($op['itens'],$op['dhFatoGerador'],$op['data'],$op['municipio'],$op['uf'],$op['CRT'],$op['tpDoc']);$out['operation']['apiExtra']=$op;
            if($out['operation']['model']==='91')foreach(['opSimpNac','regApIBSCBSSN','regApTribSN'] as $key)unset($out['operation']['apiExtra'][$key]);
            foreach($d['itens'] as $it){$item=['number'=>$it['numero']??'','cst'=>$it['cst']??'','cClassTrib'=>$it['cClassTrib']??'','base'=>$it['baseCalculo']??null,'baseMode'=>'manual','ncm'=>$it['ncm']??'','nbs'=>$it['nbs']??'','quantity'=>$it['quantidade']??null,'unit'=>$it['unidade']??'','activity'=>$it['cAtivSN']??'','selectiveValue'=>$it['valorImpostoSeletivo']??null,'classificationState'=>'importada'];$extra=$it;foreach(['numero','cst','cClassTrib','baseCalculo','ncm','nbs','quantidade','unidade','cAtivSN','valorImpostoSeletivo'] as $k)unset($extra[$k]);$item['apiExtra']=$extra;$out['items'][]=$item;}
            if($out['operation']['model']==='66')foreach($out['items'] as &$item)$item['baseKind']=$out['operation']['regime'];unset($item);
            if(in_array($out['operation']['model'],['57','63','91','97'],true))foreach($out['items'] as &$item){$item['baseKind']=$out['operation']['regime'];foreach(['tribISSQN','tpRetISSQN','tpBM'] as $key)if(isset($item['apiExtra'][$key])){$item['nfse'][$key]=$item['apiExtra'][$key];unset($item['apiExtra'][$key]);}}unset($item);
            return Document::normalize($out);
        }
        if(isset($d['NFSe']['infNFSe'])&&is_array($d['NFSe'])){$dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(NfseImportService::NS,'NFSe');$dom->appendChild($root);$this->elements($dom,$root,$d['NFSe']);return (new XmlImportService())->import($dom->saveXML());}
        $bpe=$d['bpeProc']['BPe']??$d['BPe']??null;if(is_array($bpe)&&isset($bpe['infBPe'])){$dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(BpeImportService::NS,'BPe');$dom->appendChild($root);$this->elements($dom,$root,$bpe);return (new XmlImportService())->import($dom->saveXML());}
        $nf3e=$d['nf3eProc']['NF3e']??$d['NF3e']??null;if(is_array($nf3e)&&isset($nf3e['infNF3e'])){$dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(Nf3eImportService::NS,'NF3e');$dom->appendChild($root);$this->elements($dom,$root,$nf3e);return (new XmlImportService())->import($dom->saveXML());}
        $simplified=$d['cteSimpProc']['CTeSimp']??$d['CTeSimp']??null;if(is_array($simplified)&&isset($simplified['infCte'])){$dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(CteImportService::NS,'CTeSimp');$dom->appendChild($root);$this->elements($dom,$root,$simplified);return (new XmlImportService())->import($dom->saveXML());}
        $cte=$d['cteProc']['CTe']??$d['CTe']??null;if(is_array($cte)&&isset($cte['infCte'])){$dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(CteImportService::NS,'CTe');$root->setAttribute('versao','4.00');$dom->appendChild($root);$this->elements($dom,$root,$cte);return (new XmlImportService())->import($dom->saveXML());}
        $nfe=$d['nfeProc']['NFe']??$d['NFe']??null;
        if(is_array($nfe)&&isset($nfe['infNFe'])) {
            $dom=new \DOMDocument('1.0','UTF-8');$root=$dom->createElementNS(XmlImportService::NS,'NFe');$dom->appendChild($root);
            $this->elements($dom,$root,$nfe);return (new XmlImportService())->import($dom->saveXML());
        }
        throw new \InvalidArgumentException('Formato não reconhecido. Esperado schemaVersion 1.0; NFe.infNFe, nfeProc.NFe.infNFe ou NFSe.infNFSe (atributos em @attributes); ou payload oficial versao/itens. Chaves recebidas: '.implode(', ',array_slice(array_keys($d),0,20)));
    }
    private function elements(\DOMDocument $dom,\DOMElement $parent,array $data): void {
        foreach($data as $key=>$val){
            if($key==='@attributes'){foreach($val as $a=>$v){if(!preg_match('/^[A-Za-z][A-Za-z0-9]*$/D',$a))throw new \InvalidArgumentException('Atributo inválido.');$parent->setAttribute($a,(string)$v);}continue;}
            if(!preg_match('/^[A-Za-z][A-Za-z0-9]*$/D',(string)$key))throw new \InvalidArgumentException('Tag JSON NF-e inválida.');
            $list=is_array($val)&&array_is_list($val)?$val:[$val];
            foreach($list as $entry){$el=$dom->createElementNS($parent->namespaceURI,$key);$parent->appendChild($el);if(is_array($entry))$this->elements($dom,$el,$entry);elseif($entry!==null)$el->appendChild($dom->createTextNode((string)$entry));}
        }
    }
}
