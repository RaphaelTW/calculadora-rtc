<?php
declare(strict_types=1);
namespace Rtc\Services;
final class CteImportService {
    public const NS='http://www.portalfiscal.inf.br/cte';
    public function import(\DOMDocument $dom):array {
        $xp=new \DOMXPath($dom);$xp->registerNamespace('c',self::NS);
        $nodes=$xp->query('/c:CTe/c:infCte|/c:cteProc/c:CTe/c:infCte');
        if($nodes->length!==1)throw new \InvalidArgumentException('CT-e exige exatamente um CTe/infCte.');
        $inf=$nodes->item(0);
        $get=static function(string $path)use($xp,$inf):?string{$nodes=$xp->query($path,$inf);if($nodes->length>1)throw new \InvalidArgumentException('Campo CT-e duplicado: '.$path);return $nodes->length?$nodes->item(0)->textContent:null;};
        $tree=static function(string $path)use($xp,$inf):array{$nodes=$xp->query($path,$inf);if($nodes->length>1)throw new \InvalidArgumentException('Grupo CT-e duplicado: '.$path);return $nodes->length?(array)XmlImportService::tree($nodes->item(0)):[];};
        if($inf->getAttribute('versao')!=='4.00'||$get('c:ide/c:mod')!=='57')throw new \InvalidArgumentException('Suportado CT-e modelo 57 versão 4.00. CT-e OS e Simplificado exigem implementação própria.');
        $doc=Document::blank();$doc['operation']=array_replace($doc['operation'],[
            'model'=>'57','documentVersion'=>'4.00','number'=>$get('c:ide/c:nCT'),'series'=>$get('c:ide/c:serie'),
            'accessKey'=>preg_replace('/^CTe/','',$inf->getAttribute('Id')),'issueDate'=>$get('c:ide/c:dhEmi'),'factDate'=>$get('c:ide/c:dhEmi'),
            'nature'=>$get('c:ide/c:natOp'),'crt'=>$get('c:emit/c:CRT'),'cteContextConfirmed'=>false,
            'cte'=>['ide'=>$tree('c:ide'),'cargo'=>$tree('c:infCTeNorm/c:infCarga')]
        ]);
        $doc['issuer']=$tree('c:emit');$doc['issuer']['enderEmit']=$doc['issuer']['enderEmit']??[];
        $doc['operation']['destinationAddress']=$tree('c:dest/c:enderDest');
        if($xp->query('c:ide/c:toma3|c:ide/c:toma4',$inf)->length>1)throw new \InvalidArgumentException('CT-e com tomadores ambíguos ou duplicados.');
        $payer=$get('c:ide/c:toma3/c:toma')??$get('c:ide/c:toma4/c:toma');
        $parties=['0'=>['rem','enderReme'],'1'=>['exped','enderExped'],'2'=>['receb','enderReceb'],'3'=>['dest','enderDest'],'4'=>['ide/c:toma4','enderToma']];
        if(isset($parties[$payer??''])){[$path,$address]=$parties[$payer];$doc['recipient']=$tree('c:'.$path);if(isset($doc['recipient'][$address]))$doc['recipient']['enderDest']=$doc['recipient'][$address];}
        $doc['items']=[['number'=>'1','description'=>$get('c:ide/c:natOp')?:'Prestação de transporte CT-e','cfop'=>$get('c:ide/c:CFOP'),
            'productValue'=>$get('c:vPrest/c:vTPrest'),'base'=>$get('c:imp/c:IBSCBS/c:gIBSCBS/c:vBC'),
            'baseKind'=>'regular','baseMode'=>'manual','cst'=>$get('c:imp/c:IBSCBS/c:CST'),'cClassTrib'=>$get('c:imp/c:IBSCBS/c:cClassTrib'),
            'classificationState'=>'importada','apiExtra'=>[],'originalTaxes'=>$tree('c:imp')]];
        $doc['sourceTotals']=['CTe'=>['vPrest'=>$tree('c:vPrest'),'vTotDFe'=>$get('c:imp/c:vTotDFe')]];
        $doc=Document::normalize($doc);
        $doc['warnings']=['CT-e: confira o regime, fato gerador, tomador e local de incidência. A emissão é referência inicial, sem incidência automática.',
            'Base importada somente de imp/IBSCBS/gIBSCBS/vBC. Valor da carga, valor recebido e base ICMS não substituem a base IBS/CBS. Valores ausentes exigem preenchimento.',
            'O CT-e representa uma prestação agregada. Pesos, volumes e NF-e referenciadas não são itens nem NCM/NBS da prestação.',
            'XML fiscal CT-e não é gerado nesta versão. Importação e simulação não comprovam XSD, assinatura ou autorização.'];
        return $doc;
    }
}
