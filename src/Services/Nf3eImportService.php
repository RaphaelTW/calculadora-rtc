<?php
declare(strict_types=1);
namespace Rtc\Services;
final class Nf3eImportService {
    public const NS='http://www.portalfiscal.inf.br/nf3e';
    public function import(\DOMDocument $dom):array {
        $xp=new \DOMXPath($dom);$xp->registerNamespace('e',self::NS);
        $infos=$xp->query('/e:NF3e/e:infNF3e|/e:nf3eProc/e:NF3e/e:infNF3e');
        if($infos->length!==1)throw new \InvalidArgumentException('NF3e exige exatamente um NF3e/infNF3e no namespace oficial.');
        $inf=$infos->item(0);
        $get=static function(string $path,?\DOMNode $context=null)use($xp,$inf):?string{$nodes=$xp->query($path,$context??$inf);if($nodes->length>1)throw new \InvalidArgumentException('Campo NF3e duplicado: '.$path);return $nodes->length?$nodes->item(0)->textContent:null;};
        $tree=static function(string $path,?\DOMNode $context=null)use($xp,$inf):array{$nodes=$xp->query($path,$context??$inf);if($nodes->length>1)throw new \InvalidArgumentException('Grupo NF3e duplicado: '.$path);return $nodes->length?(array)XmlImportService::tree($nodes->item(0)):[];};
        if($inf->getAttribute('versao')!=='1.00'||$get('e:ide/e:mod')!=='66')throw new \InvalidArgumentException('Suportada NF3e modelo 66 versão 1.00.');
        if(!$xp->query('e:NFdet',$inf)->length)throw new \InvalidArgumentException('NF3e fora do leiaute oficial: faltam NFdet/det/detItem. Não use det/prod direto; confira também finalidade, valores e assinatura no XSD oficial.');
        if($get('e:ide/e:finNF3e')!=='1'||$xp->query('e:NFdet',$inf)->length!==1||$xp->query('e:NFdet/@chNF3eAnt|e:NFdet/e:det/e:gAjusteNF3eAnt|e:NFdet/e:det/e:detItemAnt|e:gSub|e:gJudic|e:gSCEE',$inf)->length)throw new \InvalidArgumentException('NF3e: esta versão lê notas normais com um grupo NFdet, sem ajustes, substituição ou decisão judicial. Confira NFdet/det/detItem no leiaute oficial.');
        $details=$xp->query('e:NFdet/e:det',$inf);
        if(!$details->length)throw new \InvalidArgumentException('NF3e sem itens oficiais NFdet/det/detItem; det/prod direto não pertence a este leiaute.');
        $d=Document::blank();$d['operation']=array_replace($d['operation'],[
            'model'=>'66','documentVersion'=>'1.00','number'=>$get('e:ide/e:nNF'),'series'=>$get('e:ide/e:serie'),
            'accessKey'=>preg_replace('/^NF3e/','',$inf->getAttribute('Id')),'issueDate'=>$get('e:ide/e:dhEmi'),'factDate'=>$get('e:ide/e:dhEmi'),
            'nf3eContextConfirmed'=>false,'nf3e'=>['ide'=>$tree('e:ide'),'acessante'=>$tree('e:acessante')]
        ]);
        $d['issuer']=$tree('e:emit');$d['recipient']=$tree('e:dest');
        // Official TUMedItem domain, kept separately from the calculation base.
        $units=['1'=>'kW','2'=>'kWh','3'=>'kVAr','4'=>'kVArh','5'=>'UN'];
        foreach($details as $det){
            if($xp->query('e:detItem',$det)->length!==1||$xp->query('e:detItem/e:prod',$det)->length!==1||$xp->query('e:detItem/e:gProcRef|e:detItem/e:prod/e:indDevolucao|e:detItem/e:prod/e:gPagAntecipado|e:detItem/e:imposto/e:IBSCBS/e:indDoacao|e:detItem/e:imposto/e:IBSCBS/e:gEstornoCred',$det)->length)throw new \InvalidArgumentException('NF3e: item exige detItem/prod único, sem processo, devolução, antecipação, doação ou estorno nesta versão.');
            $unit=$get('e:detItem/e:prod/e:uMed',$det);
            if($unit!==null&&!isset($units[$unit]))throw new \InvalidArgumentException('NF3e: unidade uMed fora do domínio oficial.');
            $d['items'][]=['number'=>$det->getAttribute('nItem'),'code'=>$get('e:detItem/e:prod/e:cProd',$det),'description'=>$get('e:detItem/e:prod/e:xProd',$det),
                'cfop'=>$get('e:detItem/e:prod/e:CFOP',$det),'quantity'=>$get('e:detItem/e:prod/e:qFaturada',$det),'unit'=>$unit===null?null:$units[$unit],
                'unitPrice'=>$get('e:detItem/e:prod/e:vItem',$det),'productValue'=>$get('e:detItem/e:prod/e:vProd',$det),
                'base'=>$get('e:detItem/e:imposto/e:IBSCBS/e:gIBSCBS/e:vBC',$det),'baseMode'=>'manual','baseKind'=>'regular',
                'cst'=>$get('e:detItem/e:imposto/e:IBSCBS/e:CST',$det),'cClassTrib'=>$get('e:detItem/e:imposto/e:IBSCBS/e:cClassTrib',$det),
                'nf3e'=>['cClass'=>$get('e:detItem/e:prod/e:cClass',$det),'uMed'=>$unit,'prod'=>$tree('e:detItem/e:prod',$det)],
                'classificationState'=>'importada','apiExtra'=>[],'originalTaxes'=>$tree('e:detItem/e:imposto',$det)];
        }
        $d['sourceTotals']=['NF3e'=>$tree('e:total')];$d=Document::normalize($d);
        $d['warnings']=['NF3e: confira a data, contexto da instalação, classificação e local de incidência. Nenhum endereço determina automaticamente a incidência.',
            'Base importada somente de detItem/imposto/IBSCBS/gIBSCBS/vBC. Base ICMS, quantidade faturada, vItem unitário e vProd não substituem a base IBS/CBS.',
            'cClass da NF3e não é cClassTrib IBS/CBS e não define NCM/NBS. Ausências permanecem pendentes.',
            'Suporte ao motor Regular. O motor Simples atual recusa o modelo 66. XML fiscal NF3e não é gerado; importação não comprova XSD, assinatura ou autorização.'];
        return $d;
    }
}
