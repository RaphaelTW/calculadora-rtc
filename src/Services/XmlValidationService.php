<?php
declare(strict_types=1);
namespace Rtc\Services;
final class XmlValidationService {
    public function validate(string $xml,bool $groups=false): array {
        $dom=XmlImportService::parse($xml);
        if(!$groups&&$dom->documentElement->namespaceURI===Nf3eImportService::NS){
            $name=$dom->documentElement->localName;
            if(!in_array($name,['NF3e','nf3eProc'],true))throw new \InvalidArgumentException('Raiz NF3e não reconhecida.');
            $xp=new \DOMXPath($dom);$xp->registerNamespace('e',Nf3eImportService::NS);$infos=$xp->query('/e:NF3e/e:infNF3e|/e:nf3eProc/e:NF3e/e:infNF3e');
            if($infos->length!==1||$infos->item(0)->getAttribute('versao')!=='1.00')throw new \InvalidArgumentException('Validação NF3e exige infNF3e versão 1.00.');
            $schema=ROOT.'/schemas/xsd/nf3e/nt2026004-1.02/'.($name==='nf3eProc'?'procNF3e':'nf3e').'_v1.00.xsd';
            if(!is_file($schema))throw new \RuntimeException('XSD NF3e não instalado; execute scripts/instalar-xsd-nf3e.ps1.');
            $previous=libxml_use_internal_errors(true);libxml_clear_errors();$valid=$dom->schemaValidate($schema,LIBXML_NONET);$errors=array_map(fn($e)=>['line'=>$e->line,'message'=>trim($e->message)],libxml_get_errors());libxml_clear_errors();libxml_use_internal_errors($previous);
            return ['valid'=>$valid,'errors'=>$errors,'schema'=>'NF3e 1.00a / NT 2026.004 RTC 1.02','scope'=>'Estrutura original; não verifica assinatura criptográfica nem autorização.'];
        }
        if(!$groups&&$dom->documentElement->namespaceURI===CteImportService::NS){
            $name=$dom->documentElement->localName;
            if(!in_array($name,['CTe','cteProc','CTeSimp','cteSimpProc'],true))throw new \InvalidArgumentException('Validação CT-e requer CTe, cteProc, CTeSimp ou cteSimpProc no leiaute 4.00.');
            $schemaName=match($name){'CTe'=>'cte','cteProc'=>'procCTe','CTeSimp'=>'cteSimp','cteSimpProc'=>'procCTeSimp'};
            $schema=ROOT.'/schemas/xsd/cte/nt2026005/'.$schemaName.'_v4.00.xsd';
            if(!is_file($schema))throw new \RuntimeException('XSD oficial CT-e não instalado; execute scripts/instalar-xsd-cte.ps1.');
            $previous=libxml_use_internal_errors(true);libxml_clear_errors();$valid=$dom->schemaValidate($schema,LIBXML_NONET);$errors=array_map(fn($e)=>['line'=>$e->line,'message'=>trim($e->message)],libxml_get_errors());libxml_clear_errors();libxml_use_internal_errors($previous);
            return ['valid'=>$valid,'errors'=>$errors,'schema'=>(str_contains($name,'Simp')?'CT-e Simplificado':'CT-e').' 4.00 / NT 2026.005 RTC SN 1.00','scope'=>'Estrutura original CT-e; não verifica assinatura criptográfica ou autorização.'];
        }
        if(!$groups&&$dom->documentElement->namespaceURI===NfseImportService::NS&&$dom->documentElement->localName==='NFSe'){
            $version=$dom->documentElement->getAttribute('versao');
            $relative=match($version){'1.00'=>'nfse/1.01/Schemas/1.00/NFSe_v1.00.xsd','1.01'=>'nfse/1.01/Schemas/1.01/NFSe_v1.01.xsd','1.02'=>'nfse/1.02/1.02/NFSe_v1.02.xsd',default=>throw new \InvalidArgumentException('Versão NFS-e sem XSD oficial instalado.')};
            $schema=ROOT.'/schemas/xsd/'.$relative;if(!is_file($schema))throw new \RuntimeException('XSD nacional de NFS-e não instalado; consulte o manifesto.');
            $previous=libxml_use_internal_errors(true);libxml_clear_errors();$valid=$dom->schemaValidate($schema,LIBXML_NONET);
            $errors=array_map(fn($e)=>['line'=>$e->line,'message'=>trim($e->message)],libxml_get_errors());libxml_clear_errors();libxml_use_internal_errors($previous);
            return ['valid'=>$valid,'errors'=>$errors,'schema'=>'NFS-e nacional v'.$version,'scope'=>'Estrutura original NFS-e; não verifica assinatura criptográfica nem autorização.'];
        }
        if(!$groups&&$dom->documentElement->namespaceURI===BpeImportService::NS){
            $name=$dom->documentElement->localName;if(!in_array($name,['BPe','bpeProc'],true))throw new \InvalidArgumentException('Raiz BP-e não suportada.');
            $schema=ROOT.'/schemas/xsd/bpe/nt2026004-1.02/'.($name==='bpeProc'?'procBPe':'bpe').'_v1.00.xsd';
            if(!is_file($schema))throw new \RuntimeException('XSD BP-e não instalado; execute scripts/instalar-xsd-bpe.ps1.');
            $prev=libxml_use_internal_errors(true);libxml_clear_errors();$valid=$dom->schemaValidate($schema,LIBXML_NONET);$errors=array_map(fn($e)=>['line'=>$e->line,'message'=>trim($e->message)],libxml_get_errors());libxml_clear_errors();libxml_use_internal_errors($prev);
            return ['valid'=>$valid,'errors'=>$errors,'schema'=>'BP-e 1.00b / NT 2026.004 RTC 1.02','scope'=>'Estrutura original; não verifica assinatura criptográfica nem autorização.'];
        }
        if(!$groups&&$dom->documentElement->localName==='nfeProc'){
            $xp=new \DOMXPath($dom);$xp->registerNamespace('n',XmlImportService::NS);$nfe=$xp->query('/n:nfeProc/n:NFe')->item(0);
            if(!$nfe)throw new \InvalidArgumentException('NF-e não encontrada.');$copy=new \DOMDocument();$copy->appendChild($copy->importNode($nfe,true));$dom=$copy;
        }
        $schema=ROOT.'/schemas/xsd/'.($groups?'grupos-nfe.xsd':Settings::get()['xsd']);
        if(!is_file($schema))throw new \RuntimeException('Schema XSD oficial não instalado.');
        $prev=libxml_use_internal_errors(true);libxml_clear_errors();
        // Only packaged local schemas are accepted; user schemaLocation is never followed.
        $valid=$dom->schemaValidate($schema,LIBXML_NONET);
        $errors=array_map(fn($e)=>['line'=>$e->line,'message'=>trim($e->message)],libxml_get_errors());libxml_clear_errors();libxml_use_internal_errors($prev);
        return ['valid'=>$valid,'errors'=>$errors,'schema'=>$groups?'Envelope local + tipos oficiais PL010g v1.03':'PL010g v1.03 / nfe_v4.00.xsd','scope'=>$groups?'Grupos tributários; não equivale à validação de NF-e completa.':'Estrutura da NFe; não verifica assinatura criptográfica nem autorização SEFAZ.'];
    }
}
