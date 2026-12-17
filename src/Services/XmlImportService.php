<?php
declare(strict_types=1);
namespace Rtc\Services;
final class XmlImportService {
    const NS='http://www.portalfiscal.inf.br/nfe';
    public static function parse(string $xml): \DOMDocument {
        if(strlen($xml)>Settings::get()['max_upload_mb']*1024*1024)throw new \InvalidArgumentException('XML excede tamanho permitido.');
        if(preg_match('/<!\s*(DOCTYPE|ENTITY)/i',$xml)||str_contains($xml,"\0"))throw new \InvalidArgumentException('DTD, entidades e XML binário são proibidos.');
        $prev=libxml_use_internal_errors(true);libxml_clear_errors();
        $dom=new \DOMDocument();$dom->resolveExternals=false;$dom->substituteEntities=false;
        $ok=$dom->loadXML($xml,LIBXML_NONET|LIBXML_NOBLANKS);
        $errors=libxml_get_errors();libxml_clear_errors();libxml_use_internal_errors($prev);
        if(!$ok||$dom->doctype)throw new \InvalidArgumentException('XML inválido: '.trim($errors[0]->message??'estrutura não reconhecida.'));
        return $dom;
    }
    public static function tree(\DOMElement $node): mixed {
        $out=[];
        foreach($node->childNodes as $child)if($child instanceof \DOMElement){$key=$child->localName;$value=self::tree($child);if(array_key_exists($key,$out)){if(!is_array($out[$key])||!array_is_list($out[$key]))$out[$key]=[$out[$key]];$out[$key][]=$value;}else $out[$key]=$value;}
        return $out ?: $node->textContent;
    }
    public function import(string $xml): array {
        $dom=self::parse($xml);$root=$dom->documentElement;
        if(in_array($root->localName,['BPe','bpeProc'],true)&&$root->namespaceURI===BpeImportService::NS)return (new BpeImportService())->import($dom);
        if(in_array($root->localName,['NF3e','nf3eProc'],true)&&$root->namespaceURI===Nf3eImportService::NS)return (new Nf3eImportService())->import($dom);
        if(in_array($root->localName,['CTeSimp','cteSimpProc'],true)&&$root->namespaceURI===CteImportService::NS)return (new CteSimplifiedImportService())->import($dom);
        if(in_array($root->localName,['CTe','cteProc'],true)&&$root->namespaceURI===CteImportService::NS)return (new CteImportService())->import($dom);
        if($root->localName==='NFSe'&&$root->namespaceURI===NfseImportService::NS)return (new NfseImportService())->import($dom);
        if(!in_array($root->localName,['NFe','nfeProc'],true)||$root->namespaceURI!==self::NS)throw new \InvalidArgumentException('Esperado NFe ou nfeProc (NF-e 55 ou NFC-e 65), BPe ou bpeProc (63), CTe ou cteProc (CT-e 57), CTeSimp ou cteSimpProc (Simplificado), NF3e ou nf3eProc (66), ou NFSe nacional, no namespace oficial.');
        $xp=new \DOMXPath($dom);$xp->registerNamespace('n',self::NS);
        $inf=$xp->query('/n:NFe/n:infNFe|/n:nfeProc/n:NFe/n:infNFe');
        if($inf->length!==1)throw new \InvalidArgumentException('Exatamente uma NF-e é exigida.');$inf=$inf->item(0);
        $get=static function(string $path,?\DOMNode $ctx=null)use($xp,$inf):?string{$v=$xp->query($path,$ctx??$inf);if($v->length>1)throw new \InvalidArgumentException('Campo NF-e/NFC-e duplicado: '.$path);return $v->length?$v->item(0)->textContent:null;};
        $model=$get('n:ide/n:mod');if(!in_array($model,['55','65'],true))throw new \InvalidArgumentException('Suportadas NF-e 55 e NFC-e 65.');
        if($model==='65'&&$inf->getAttribute('versao')!=='4.00')throw new \InvalidArgumentException('NFC-e exige leiaute 4.00.');
        $d=Document::blank();
        $d['operation']=array_replace($d['operation'],['model'=>$model,'number'=>$get('n:ide/n:nNF'),'series'=>$get('n:ide/n:serie'),'accessKey'=>preg_replace('/^NFe/','',$inf->getAttribute('Id')),'issueDate'=>$get('n:ide/n:dhEmi'),'factDate'=>$get('n:ide/n:dhEmi'),'nature'=>$get('n:ide/n:natOp'),'type'=>$get('n:ide/n:tpNF'),'purpose'=>$get('n:ide/n:finNFe'),'crt'=>$get('n:emit/n:CRT'),'delivery'=>$get('n:entrega/n:xLgr')]);
        foreach(['issuer'=>'emit','recipient'=>'dest'] as $key=>$tag){$el=$xp->query('n:'.$tag,$inf)->item(0);$d[$key]=$el?self::tree($el):[];}
        $map=['code'=>'cProd','description'=>'xProd','ncm'=>'NCM','cest'=>'CEST','cfop'=>'CFOP','gtin'=>'cEAN','unit'=>'uCom','quantity'=>'qCom','unitPrice'=>'vUnCom','productValue'=>'vProd','freight'=>'vFrete','insurance'=>'vSeg','discount'=>'vDesc','other'=>'vOutro','taxGtin'=>'cEANTrib','taxUnit'=>'uTrib','taxQuantity'=>'qTrib','taxUnitPrice'=>'vUnTrib'];
        foreach($xp->query('n:det',$inf) as $det){
            $item=['number'=>$det->getAttribute('nItem'),'classificationState'=>'importada','apiExtra'=>[],'components'=>[],'baseMode'=>'manual'];
            foreach($map as $key=>$tag)$item[$key]=$get('n:prod/n:'.$tag,$det);
            $tax=$xp->query('n:imposto',$det)->item(0);$item['originalTaxes']=$tax?self::tree($tax):[];
            $item['cst']=$get('n:imposto/n:IBSCBS/n:CST',$det);$item['cClassTrib']=$get('n:imposto/n:IBSCBS/n:cClassTrib',$det);
            // Base anterior é referência; deve ser conferida antes de recalcular.
            $item['base']=$get('n:imposto/n:IBSCBS/n:gIBSCBS/n:vBC',$det);
            $item['selectiveValue']=$get('n:imposto/n:IS/n:vIS',$det);
            foreach(['vProd','vFrete','vSeg','vDesc','vOutro'] as $tag){$v=$get('n:prod/n:'.$tag,$det);if($v!==null)$item['components'][$tag]=$v;}
            foreach(['vII','vPIS','vCOFINS','vICMS','vICMSUFDest','vFCP','vFCPUFDest','vICMSMono','vISSQN'] as $tag){$nodes=$xp->query('n:imposto//n:'.$tag,$det);if($nodes->length===1)$item['components'][$tag]=$nodes->item(0)->textContent;}
            $d['items'][]=$item;
        }
        $total=$xp->query('n:total',$inf)->item(0);$d['sourceTotals']=$total?self::tree($total):[];
        $d=Document::normalize($d);
        $d['warnings']=['Confira o fato gerador, a classificação, a base e o local de incidência. O endereço do destinatário não determina automaticamente a incidência.','Campos tributários ausentes permanecem pendentes; não são convertidos em zero.'];
        return $d;
    }
}
