<?php
declare(strict_types=1);
namespace Rtc\Services;
final class XmlValidationService {
    public function validate(string $xml,bool $groups=false): array {
        $dom=XmlImportService::parse($xml);
        if(!$groups&&$dom->documentElement->namespaceURI===NfseImportService::NS&&$dom->documentElement->localName==='NFSe'){
            $version=$dom->documentElement->getAttribute('versao');
            $relative=match($version){'1.00'=>'nfse/1.01/Schemas/1.00/NFSe_v1.00.xsd','1.01'=>'nfse/1.01/Schemas/1.01/NFSe_v1.01.xsd','1.02'=>'nfse/1.02/1.02/NFSe_v1.02.xsd',default=>throw new \InvalidArgumentException('Versão NFS-e sem XSD oficial instalado.')};
            $schema=ROOT.'/schemas/xsd/'.$relative;if(!is_file($schema))throw new \RuntimeException('XSD nacional de NFS-e não instalado; consulte o manifesto.');
            $previous=libxml_use_internal_errors(true);libxml_clear_errors();$valid=$dom->schemaValidate($schema,LIBXML_NONET);
            $errors=array_map(fn($e)=>['line'=>$e->line,'message'=>trim($e->message)],libxml_get_errors());libxml_clear_errors();libxml_use_internal_errors($previous);
            return ['valid'=>$valid,'errors'=>$errors,'schema'=>'NFS-e nacional v'.$version,'scope'=>'Estrutura original NFS-e; não verifica assinatura criptográfica nem autorização.'];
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
