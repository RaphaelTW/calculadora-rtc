<?php
declare(strict_types=1);
namespace Rtc\Services;

/** CT-e Simplificado 4.00: modelo fiscal 57, discriminador 97 no motor RTC. */
final class CteSimplifiedImportService {
    public function import(\DOMDocument $dom):array {
        $xp=new \DOMXPath($dom);$xp->registerNamespace('c',CteImportService::NS);
        $nodes=$xp->query('/c:CTeSimp/c:infCte|/c:cteSimpProc/c:CTeSimp/c:infCte');
        if($nodes->length!==1)throw new \InvalidArgumentException('CT-e Simplificado exige exatamente um CTeSimp/infCte.');
        $inf=$nodes->item(0);
        $get=static function(\DOMNode $node,string $path)use($xp):?string{$nodes=$xp->query($path,$node);if($nodes->length>1)throw new \InvalidArgumentException('Campo CT-e Simplificado duplicado: '.$path);return $nodes->length?$nodes->item(0)->textContent:null;};
        $tree=static function(\DOMNode $node,string $path)use($xp):array{$nodes=$xp->query($path,$node);if($nodes->length>1)throw new \InvalidArgumentException('Grupo CT-e Simplificado duplicado: '.$path);return $nodes->length?(array)XmlImportService::tree($nodes->item(0)):[];};
        if($inf->getAttribute('versao')!=='4.00'||$get($inf,'c:ide/c:mod')!=='57'||!in_array($get($inf,'c:ide/c:tpCTe'),['5','6'],true))throw new \InvalidArgumentException('CT-e Simplificado requer versão 4.00, modelo fiscal 57 e tpCTe 5 ou 6.');
        $details=$xp->query('c:det',$inf);
        if(!$details->length)throw new \InvalidArgumentException('CT-e Simplificado sem detalhamento das prestações.');
        $doc=Document::blank();$doc['operation']=array_replace($doc['operation'],[
            'model'=>'97','fiscalModel'=>'57','documentVersion'=>'4.00','number'=>$get($inf,'c:ide/c:nCT'),'series'=>$get($inf,'c:ide/c:serie'),
            'accessKey'=>preg_replace('/^CTe/','',$inf->getAttribute('Id')),'issueDate'=>$get($inf,'c:ide/c:dhEmi'),'factDate'=>$get($inf,'c:ide/c:dhEmi'),
            'nature'=>$get($inf,'c:ide/c:natOp'),'crt'=>$get($inf,'c:emit/c:CRT'),'cteContextConfirmed'=>false,
            'cte'=>['ide'=>$tree($inf,'c:ide'),'cargo'=>$tree($inf,'c:infCarga')]
        ]);
        $doc['issuer']=$tree($inf,'c:emit');$doc['recipient']=$tree($inf,'c:toma');
        if(isset($doc['recipient']['enderToma']))$doc['recipient']['enderDest']=$doc['recipient']['enderToma'];
        foreach($details as $detail){
            $number=$detail->getAttribute('nItem');
            if(!preg_match('/^[1-9][0-9]{0,2}$/D',$number)||(int)$number>990)throw new \InvalidArgumentException('CT-e Simplificado: nItem ausente ou inválido.');
            $route=$tree($inf,'c:ide');
            foreach(['cMunIni','xMunIni','cMunFim','xMunFim'] as $key)$route[$key]=$get($detail,'c:'.$key);
            $doc['items'][]=['number'=>$number,'description'=>($get($inf,'c:ide/c:natOp')?:'Prestação de transporte').' · '.($route['xMunIni']??'').' → '.($route['xMunFim']??''),
                'cfop'=>$get($inf,'c:ide/c:CFOP'),'productValue'=>$get($detail,'c:vPrest'),'base'=>$get($detail,'c:IBSCBS/c:gIBSCBS/c:vBC'),
                'baseKind'=>'regular','baseMode'=>'manual','cst'=>$get($detail,'c:IBSCBS/c:CST'),'cClassTrib'=>$get($detail,'c:IBSCBS/c:cClassTrib'),
                'classificationState'=>'importada','apiExtra'=>[],'originalTaxes'=>['IBSCBS'=>$tree($detail,'c:IBSCBS')],
                'cteSimplified'=>['route'=>array_intersect_key($route,array_flip(['cMunIni','xMunIni','cMunFim','xMunFim','UFIni','UFFim'])),'detail'=>XmlImportService::tree($detail)]];
        }
        $doc['sourceTotals']=['CTeSimplificado'=>['total'=>$tree($inf,'c:total')]];
        $doc=Document::normalize($doc);
        $doc['warnings']=['CT-e Simplificado: cada det é uma prestação própria; NF-e referenciadas, carga e valores recebidos não são itens nem bases IBS/CBS.',
            'Confira a base e a classificação de cada prestação. Somente det/IBSCBS/gIBSCBS/vBC é importado como base; ausências exigem preenchimento.',
            'Confirme regime, fato gerador, tomador e local de incidência aplicável a todas as prestações selecionadas. Os percursos originais são preservados por item; nenhum endereço presume incidência.',
            'Importação e simulação não comprovam XSD, assinatura ou autorização. Geração de XML fiscal CT-e Simplificado não homologada.'];
        return $doc;
    }
}
