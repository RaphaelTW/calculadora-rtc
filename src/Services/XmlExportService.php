<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Api\RtcRegularClient;
use Rtc\Helpers\{Json,Decimal};
final class XmlExportService {
    public function simulation(array $document,?array $calculation): string {
        $dom=new \DOMDocument('1.0','UTF-8');$dom->formatOutput=true;
        $root=$dom->createElement('SimulacaoRTC');$root->setAttribute('versao','1.0');$root->setAttribute('validadeFiscal','nenhuma');$dom->appendChild($root);
        $this->add($dom,$root,['aviso'=>'SIMULAÇÃO SEM VALIDADE FISCAL','documento'=>$document,'calculo'=>$calculation,'exportadoEm'=>date(DATE_ATOM)]);
        return $dom->saveXML();
    }
    private function add(\DOMDocument $dom,\DOMElement $parent,mixed $value): void {
        if(is_array($value)){foreach($value as $key=>$v){$name=is_int($key)?'registro':(preg_match('/^[A-Za-z_][A-Za-z0-9_.-]*$/D',(string)$key)?(string)$key:'campo');$el=$dom->createElement($name);if($name==='campo')$el->setAttribute('nome',(string)$key);$parent->appendChild($el);$this->add($dom,$el,$v);}}
        elseif($value!==null)$parent->appendChild($dom->createTextNode(is_bool($value)?($value?'true':'false'):(string)$value));
    }
    public function groups(array $calculation): string {
        if(in_array((string)($calculation['document']['operation']['model']??'55'),['63','65'],true))throw new \RuntimeException('XML fiscal NFC-e/BP-e não homologado; exporte simulação, JSON ou CSV.');
        if((string)($calculation['document']['operation']['model']??'55')==='66')throw new \RuntimeException('NF3e: XML fiscal não homologado; exporte simulação, JSON, CSV ou rastreio.');
        if(in_array((string)($calculation['document']['operation']['model']??'55'),['57','97'],true))throw new \RuntimeException('CT-e: geração de XML fiscal não homologada. Exporte simulação, JSON, CSV ou rastreio.');
        if((string)($calculation['document']['operation']['model']??'55')==='91')throw new \RuntimeException('NFS-e: exportação fiscal XML ainda não validada. Exporte simulação, JSON, CSV, payload ou resposta original.');
        if(!empty($calculation['combinedIndividualResults']))throw new \RuntimeException('Use Calcular todos para gerar grupos XML com consolidação oficial em uma única execução.');
        if($calculation['document']['operation']['regime']!=='regular')throw new \RuntimeException('O contrato do Simples não documenta geração de grupos NF-e. Exporte a simulação.');
        if(!($calculation['totals']['complete']??false))throw new \RuntimeException('Há itens pendentes; exportação fiscal bloqueada.');
        $response=$calculation['response'];foreach($response['objetos'] as &$obj){
            unset($obj['estadoItem'],$obj['erros']);
            // ImpostoSeletivoDomain marca pISEspec deprecated e manda utilizar adRemIS.
            // O gerador replica os dois se ambos forem enviados; TIS do XSD só admite adRemIS.
            if(isset($obj['tribCalc']['IS']['pISEspec'])){
                $is=$obj['tribCalc']['IS'];
                if(!isset($is['adRemIS'])||bccomp(Decimal::valid($is['pISEspec']),Decimal::valid($is['adRemIS']),16)!==0)throw new \RuntimeException('IS: campo legado pISEspec sem adRemIS equivalente. Exportação bloqueada.');
                unset($obj['tribCalc']['IS']['pISEspec']);
            }
        }unset($obj);
        $c=new RtcRegularClient();
        $xml=$c->request('POST','/calculadora/xml/generate',$response,['tipo'=>'nfe']);
        if(!is_string($xml))throw new \RuntimeException('Motor não retornou XML.');
        $v=(new XmlValidationService())->validate($xml,true);
        if(!$v['valid'])throw new \RuntimeException('Grupos incompatíveis com XSD: '.Json::encode($v['errors']));
        $official=$c->request('POST','/calculadora/xml/validate',null,['tipo'=>'nfe','subtipo'=>'grupo'],$xml);
        if($official!==true && $official!=='true')throw new \RuntimeException('Motor oficial não confirmou a validação dos grupos.');
        return $xml;
    }
    public function draft(string $original,array $calculation): string {
        if(in_array((string)($calculation['document']['operation']['model']??'55'),['63','65'],true))throw new \RuntimeException('XML fiscal NFC-e/BP-e não homologado; exporte simulação, JSON ou CSV.');
        if((string)($calculation['document']['operation']['model']??'55')==='66')throw new \RuntimeException('NF3e: XML fiscal não homologado; exporte simulação, JSON, CSV ou rastreio.');
        if(in_array((string)($calculation['document']['operation']['model']??'55'),['57','97'],true))throw new \RuntimeException('CT-e: geração de XML fiscal não homologada. Exporte simulação, JSON, CSV ou rastreio.');
        if((string)($calculation['document']['operation']['model']??'55')==='91')throw new \RuntimeException('NFS-e: minuta fiscal não disponível. O XML original é preservado; exporte a simulação.');
        if($calculation['partialSelection'])throw new \RuntimeException('Calcule todos os itens antes de gerar minuta.');
        $originalDoc=(new XmlImportService())->import($original);$d=$calculation['document'];
        if(count($originalDoc['items'])!==count($d['items']))throw new \RuntimeException('Quantidade de itens difere do XML original; exporte simulação.');
        $idx=[];foreach($originalDoc['items'] as $it)$idx[$it['number']]=$it;
        foreach($d['items'] as $it)foreach(['code','description','ncm','cfop','quantity','unitPrice','productValue','freight','insurance','discount','other'] as $k)if(($idx[$it['number']][$k]??null)!==($it[$k]??null))throw new \RuntimeException('Dados comerciais alterados na simulação; a minuta preservaria valores diferentes. Exporte XML de simulação.');
        $groups=XmlImportService::parse($this->groups($calculation));$source=XmlImportService::parse($original);
        $xp=new \DOMXPath($source);$xp->registerNamespace('n',XmlImportService::NS);$xp->registerNamespace('ds','http://www.w3.org/2000/09/xmldsig#');
        $nfe=$xp->query('/n:NFe|/n:nfeProc/n:NFe')->item(0);$dom=new \DOMDocument('1.0','UTF-8');$dom->appendChild($dom->importNode($nfe,true));
        $xp=new \DOMXPath($dom);$xp->registerNamespace('n',XmlImportService::NS);$xp->registerNamespace('ds','http://www.w3.org/2000/09/xmldsig#');
        foreach($xp->query('//ds:Signature') as $sig)$sig->parentNode->removeChild($sig);
        $gx=new \DOMXPath($groups);$gx->registerNamespace('n',XmlImportService::NS);
        foreach($gx->query('/n:infNFe/n:det') as $det){
            $num=$det->getAttribute('nItem');if(!ctype_digit($num))throw new \RuntimeException('nItem inválido.');
            $target=$xp->query('/n:NFe/n:infNFe/n:det[@nItem="'.$num.'"]/n:imposto')->item(0);if(!$target)throw new \RuntimeException('Imposto de item original não encontrado.');
            foreach(iterator_to_array($target->childNodes) as $el)if($el instanceof \DOMElement && in_array($el->localName,['IS','IBSCBS'],true))$target->removeChild($el);
            foreach($gx->query('n:imposto/*',$det) as $el)$target->appendChild($dom->importNode($el,true));
        }
        $target=$xp->query('/n:NFe/n:infNFe/n:total')->item(0);if(!$target)throw new \RuntimeException('Totais originais ausentes.');
        foreach(iterator_to_array($target->childNodes) as $el)if($el instanceof \DOMElement && in_array($el->localName,['ISTot','IBSCBSTot'],true))$target->removeChild($el);
        // A soma vNFTot não é inventada: grupos oficiais inseridos antes do vNFTot original.
        $before=$xp->query('n:vNFTot',$target)->item(0);
        foreach($gx->query('/n:infNFe/n:total/*') as $el)$target->insertBefore($dom->importNode($el,true),$before);
        if($before)throw new \RuntimeException('O original contém vNFTot. A totalização comercial desta vigência exige validação adicional; exporte grupos e simulação.');
        $xml=$dom->saveXML();$v=(new XmlValidationService())->validate($xml);
        if(!$v['valid'])throw new \RuntimeException('Minuta bloqueada pelo XSD oficial: '.Json::encode($v['errors']).' O schema TNFe exige assinatura; ela não pode ser reaproveitada nem fabricada. Grupos e XML de simulação permanecem disponíveis.');
        return $xml;
    }
}
