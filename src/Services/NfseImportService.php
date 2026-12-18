<?php
declare(strict_types=1);
namespace Rtc\Services;
final class NfseImportService {
    public const NS='http://www.sped.fazenda.gov.br/nfse';
    public function import(\DOMDocument $dom): array {
        $root=$dom->documentElement;
        if($root->localName!=='NFSe'||$root->namespaceURI!==self::NS)throw new \InvalidArgumentException('Esperada NFS-e nacional no namespace oficial.');
        if(!in_array($root->getAttribute('versao'),['1.00','1.01','1.02'],true))throw new \InvalidArgumentException('Versão de NFS-e nacional não suportada.');
        $xp=new \DOMXPath($dom);$xp->registerNamespace('s',self::NS);
        $infos=$xp->query('/s:NFSe/s:infNFSe');$declarations=$xp->query('/s:NFSe/s:infNFSe/s:DPS/s:infDPS');
        if($infos->length!==1||$declarations->length!==1)throw new \InvalidArgumentException('NFS-e exige exatamente um infNFSe e uma DPS com infDPS.');
        $inf=$infos->item(0);$dps=$declarations->item(0);
        if($xp->query('s:serv/s:cServ',$dps)->length!==1)throw new \InvalidArgumentException('NFS-e exige um grupo de serviço cServ na DPS.');
        $get=static function(string $path,\DOMNode $context)use($xp):?string{$nodes=$xp->query($path,$context);if($nodes->length>1)throw new \InvalidArgumentException('Campo NFS-e duplicado: '.$path);return $nodes->length?$nodes->item(0)->textContent:null;};
        $tree=static function(string $path,\DOMNode $context)use($xp):array{$nodes=$xp->query($path,$context);if($nodes->length>1)throw new \InvalidArgumentException('Grupo NFS-e duplicado: '.$path);return $nodes->length?(array)XmlImportService::tree($nodes->item(0)):[];};
        $doc=Document::blank();$doc['operation']=array_replace($doc['operation'],[
            'model'=>'91','documentVersion'=>$root->getAttribute('versao'),'number'=>$get('s:nNFSe',$inf),'series'=>$get('s:serie',$dps),
            'accessKey'=>$inf->getAttribute('Id'),'issueDate'=>$get('s:dhEmi',$dps),'factDate'=>$get('s:dhEmi',$dps),'competenceDate'=>$get('s:dCompet',$dps),
            'nfseContextConfirmed'=>false,'nfse'=>array_filter([
                'opSimpNac'=>$get('s:prest/s:regTrib/s:opSimpNac',$dps),'regApTribSN'=>$get('s:prest/s:regTrib/s:regApTribSN',$dps),
                'originalIncidenceMunicipality'=>$get('s:IBSCBS/s:cLocalidadeIncid',$inf)
            ],static fn($value)=>$value!==null)
        ]);
        $doc['issuer']=$tree('s:emit',$inf)?:$tree('s:prest',$dps);$doc['recipient']=$tree('s:toma',$dps);
        if(isset($doc['issuer']['enderNac']))$doc['issuer']['enderEmit']=$doc['issuer']['enderNac'];
        if(isset($doc['recipient']['end']['endNac']))$doc['recipient']['enderDest']=$doc['recipient']['end']['endNac'];
        $destination=$tree('s:dest',$dps)?:$tree('s:IBSCBS/s:dest',$dps);
        $sameRecipient=($get('s:indDest',$dps)??$get('s:IBSCBS/s:indDest',$dps))==='0';
        $doc['operation']['destinationAddress']=$destination?($destination['end']['endNac']??[]):($sameRecipient?($doc['recipient']['enderDest']??[]):[]);
        $address=&$doc['operation']['destinationAddress'];
        if(!isset($address['UF'])&&($uf=Document::ufFromMunicipality($address['cMun']??null))!==null)$address['UF']=$uf;
        unset($address);
        if(!isset($doc['issuer']['enderEmit']['UF'])&&($uf=Document::ufFromMunicipality($doc['issuer']['enderEmit']['cMun']??null))!==null)$doc['issuer']['enderEmit']['UF']=$uf;
        $original=$tree('s:IBSCBS',$inf);
        $item=['number'=>'1','code'=>$get('s:serv/s:cServ/s:cTribNac',$dps),'cTribNac'=>$get('s:serv/s:cServ/s:cTribNac',$dps),
            'description'=>$get('s:serv/s:cServ/s:xDescServ',$dps),'nbs'=>$get('s:serv/s:cServ/s:cNBS',$dps),'cIndOp'=>$get('s:IBSCBS/s:cIndOp',$dps),
            'productValue'=>$get('s:valores/s:vServPrest/s:vServ',$dps),'discount'=>$get('s:valores/s:vDescCondIncond/s:vDescIncond',$dps),
            'base'=>$get('s:IBSCBS/s:valores/s:vBC',$inf),'baseKind'=>'regular','baseMode'=>'manual','classificationState'=>'importada','apiExtra'=>[],
            'cst'=>$get('s:IBSCBS/s:valores/s:trib/s:gIBSCBS/s:CST',$dps),'cClassTrib'=>$get('s:IBSCBS/s:valores/s:trib/s:gIBSCBS/s:cClassTrib',$dps),
            'originalTaxes'=>['IBSCBS'=>$original,'DPSIBSCBS'=>$tree('s:IBSCBS',$dps)]
        ];
        foreach(['tribISSQN'=>'s:valores/s:trib/s:tribMun/s:tribISSQN','tpRetISSQN'=>'s:valores/s:trib/s:tribMun/s:tpRetISSQN'] as $key=>$xpath){$value=$get($xpath,$dps);if($value!==null)$item['nfse'][$key]=$value;}
        $benefit=$get('s:valores/s:tpBM',$inf);if($benefit!==null)$item['nfse']['tpBM']=$benefit;
        $doc['items']=[$item];$doc['sourceTotals']=['NFSe'=>['valores'=>$tree('s:valores',$inf),'IBSCBS'=>$original,'DPSValores'=>$tree('s:valores',$dps)]];
        $doc=Document::normalize($doc);
        $doc['warnings']=[
            'NFS-e nacional: confirme o regime IBS/CBS, o fato gerador e a competência. A data/hora inicial é a emissão da DPS, como referência.',
            'Base importada exclusivamente de IBSCBS/valores/vBC. Não é a base do ISS nem a receita bruta do Simples. Confira antes de calcular.',
            'Regime e local de incidência não são escolhidos automaticamente. NBS, cClassTrib e cIndOp devem ser conferidos e validados pelo motor oficial.',
            'Importação para conferência não comprova XSD, assinatura ou autorização. XML fiscal de NFS-e não é gerado nesta versão; exporte simulação, JSON, CSV ou memória de cálculo.'
        ];return $doc;
    }
}
