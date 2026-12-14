<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Api\RtcClient;
use Rtc\Helpers\Json;

final class NfseValidationService {
    private const CATALOG='/schemas/catalogos/nfse-servicos-nacionais-v1.01.json';
    private const CATALOG_SHA256='c2343f80ab393383f9ccd14df86098cd225ba2f4f587b624f64d165b96ec0a0b';
    public const SUBITEM_WARNING='NFS-e: o código nacional completo foi preservado. O motor validou a combinação pelo subitem da LC 116, conforme a hierarquia do catálogo nacional oficial; o desdobramento de seis dígitos não recebeu validação específica do motor.';

    public function validate(RtcClient $client,array $input): array {
        $attempts=[];
        $request=static function(array $check,string $scope)use($client,&$attempts):array {
            $response=$client->request('POST','/calculadora/nfse/indicador-operacao/validate',$check);
            if(!is_array($response)||!isset($response['valido'])||!is_bool($response['valido']))throw new \RuntimeException('Resposta de validação NFS-e incompatível; cálculo bloqueado.');
            $attempts[]=['scope'=>$scope,'input'=>$check,'response'=>$response,'trace'=>$client->last];
            return ['scope'=>$scope,'input'=>$check,'response'=>$response,'trace'=>$client->last];
        };
        $full=$request($input,'codigo-informado');
        if(($full['response']['valido']??false)===true)return $full+['originalInput'=>$input,'attempts'=>$attempts];

        // A catalogued national detail belongs to a specific LC 116 subitem.
        // Never remove cTribNac, invent a code or retry a different NBS/classification.
        $code=$input['cTribNac']??'';
        if(is_string($code)&&preg_match('/^\d{6}$/D',$code)){
            $file=ROOT.self::CATALOG;
            if(!is_file($file)||hash_file('sha256',$file)!==self::CATALOG_SHA256)throw new \RuntimeException('Catálogo nacional NFS-e ausente ou com integridade divergente; validação por subitem bloqueada.');
            $catalog=Json::decode(file_get_contents($file));$entry=$catalog['codes'][$code]??null;
            if($entry!==null){
                $parent=$entry['subitemLc116']??'';
                if(!is_string($parent)||!preg_match('/^\d{4}$/D',$parent)||$parent!==substr($code,0,4))throw new \RuntimeException('Hierarquia do catálogo nacional NFS-e incompatível.');
                $check=$input;$check['cTribNac']=$parent;
                $subitem=$request($check,'subitem-lc116');
                if(($subitem['response']['valido']??false)===true)return $subitem+[
                    'originalInput'=>$input,'attempts'=>$attempts,
                    'catalog'=>['path'=>ltrim(self::CATALOG,'/'),'sha256'=>self::CATALOG_SHA256,'source'=>$catalog['source']],
                    'nationalCode'=>$code,'subitemLc116'=>$parent,'warning'=>self::SUBITEM_WARNING
                ];
            }
        }
        throw new \InvalidArgumentException('NFS-e: o motor oficial não validou os códigos informados (NBS '.($input['nbs']??'').', cClassTrib '.($input['cClassTrib']??'').', cIndOp '.($input['cIndOp']??'').', cTribNac '.($code?:'não informado').'). Confira o enquadramento; nenhum código foi alterado.');
    }
}
