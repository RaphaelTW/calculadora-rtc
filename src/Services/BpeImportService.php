<?php
declare(strict_types=1);
namespace Rtc\Services;
final class BpeImportService {
    public const NS='http://www.portalfiscal.inf.br/bpe';
    public function import(\DOMDocument $dom):array {
        $xp=new \DOMXPath($dom);$xp->registerNamespace('b',self::NS);
        $nodes=$xp->query('/b:BPe/b:infBPe|/b:bpeProc/b:BPe/b:infBPe');
        if($nodes->length!==1)throw new \InvalidArgumentException('BP-e exige exatamente um BPe/infBPe.');
        $inf=$nodes->item(0);
        $get=static function(string $path)use($xp,$inf):?string{$n=$xp->query($path,$inf);if($n->length>1)throw new \InvalidArgumentException('Campo BP-e duplicado: '.$path);return $n->length?$n->item(0)->textContent:null;};
        $tree=static function(string $path)use($xp,$inf):array{$n=$xp->query($path,$inf);if($n->length>1)throw new \InvalidArgumentException('Grupo BP-e duplicado: '.$path);return $n->length?(array)XmlImportService::tree($n->item(0)):[];};
        if($inf->getAttribute('versao')!=='1.00'||$get('b:ide/b:mod')!=='63')throw new \InvalidArgumentException('Suportado BP-e modelo 63 versão 1.00. BP-e aéreo e metropolitano exigem implementação própria.');
        if($get('b:ide/b:tpBPe')!=='0'||!in_array($get('b:ide/b:modal'),['1','3','4'],true)||$xp->query('b:infBPeSub|b:ide/b:gCompraGov|b:ide/b:gMultaJuros|b:imp/b:IBSCBS/b:indDoacao|b:imp/b:IBSCBS/b:gEstornoCred',$inf)->length)throw new \InvalidArgumentException('BP-e: suporte inicial ao bilhete normal, sem substituição, compra governamental, multa/juros, doação ou estorno.');
        $d=Document::blank();$d['operation']=array_replace($d['operation'],['model'=>'63','documentVersion'=>'1.00','number'=>$get('b:ide/b:nBP'),'series'=>$get('b:ide/b:serie'),'accessKey'=>preg_replace('/^BPe/','',$inf->getAttribute('Id')),'issueDate'=>$get('b:ide/b:dhEmi'),'factDate'=>$get('b:ide/b:dhEmi'),'crt'=>$get('b:emit/b:CRT'),'bpeContextConfirmed'=>false,'bpe'=>['ide'=>$tree('b:ide'),'passagem'=>$tree('b:infPassagem')]]);
        $d['issuer']=$tree('b:emit');$d['recipient']=$tree('b:comp');if(isset($d['recipient']['enderComp']))$d['recipient']['enderDest']=$d['recipient']['enderComp'];
        $d['items']=[['number'=>'1','description'=>'Passagem BP-e '.($get('b:ide/b:nBP')??''),'productValue'=>$get('b:infValorBPe/b:vBP'),'base'=>$get('b:imp/b:IBSCBS/b:gIBSCBS/b:vBC'),'baseKind'=>'regular','baseMode'=>'manual','cst'=>$get('b:imp/b:IBSCBS/b:CST'),'cClassTrib'=>$get('b:imp/b:IBSCBS/b:cClassTrib'),'classificationState'=>'importada','apiExtra'=>[],'originalTaxes'=>$tree('b:imp')]];
        $d['sourceTotals']=['BPe'=>['infValorBPe'=>$tree('b:infValorBPe'),'vTotDFe'=>$get('b:imp/b:vTotDFe')]];
        $d=Document::normalize($d);$d['warnings']=['BP-e normal: confira o regime, fato gerador, comprador e local de incidência. Percurso e embarque não determinam automaticamente a incidência.','Base importada somente de imp/IBSCBS/gIBSCBS/vBC; tarifa, valor pago, valor líquido e base ICMS não substituem a base IBS/CBS. Componentes da tarifa não são itens separados.','Importar e calcular não valida assinatura ou autorização. XML fiscal BP-e permanece bloqueado.'];return $d;
    }
}
