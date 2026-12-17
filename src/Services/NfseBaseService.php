<?php
declare(strict_types=1);
namespace Rtc\Services;
use Rtc\Api\RtcClient;
use Rtc\Helpers\Decimal;
final class NfseBaseService {
    public function __construct(private ?RtcClient $client=null){}
    public static function fields(int $year):array {return array_merge(['valorServico','descontoIncondicional','vCalcReeRepRes','vCalcDedRedIBSCBS'],$year<2033?['iss']:[],$year<2027?['pis','cofins']:[]);}
    public function calculate(array $operation,array $values,bool $confirmed):array {
        if(($operation['model']??'')!=='91'||($operation['regime']??'')!=='regular')throw new \InvalidArgumentException('Este serviço apura a base IBS/CBS da NFS-e no Regime Regular, não a receita do Simples.');
        if(!$confirmed)throw new \InvalidArgumentException('Confirme os componentes da base, inclusive os zeros aplicáveis.');
        $date=(string)($operation['factDate']??'');
        if(!preg_match('/^(\d{4})-(\d{2})-(\d{2})T([01]\d|2[0-3]):[0-5]\d:[0-5]\d(?:Z|[+-](?:0\d|1[0-4]):[0-5]\d)$/D',$date,$m)||!checkdate((int)$m[2],(int)$m[3],(int)$m[1]))throw new \InvalidArgumentException('Informe o fato gerador válido, com horário e fuso.');
        $year=(int)$m[1];$fields=self::fields($year);if(array_diff(array_keys($values),$fields))throw new \InvalidArgumentException('Componente não permitido para o ano do fato gerador. PIS/COFINS são vedados a partir de 2027 e ISS a partir de 2033.');
        $payload=['anoFatoGerador'=>$year];foreach($fields as $key){if(!array_key_exists($key,$values)||$values[$key]===''||$values[$key]===null)throw new \InvalidArgumentException('Confira o componente '.$key.'; informe zero expressamente quando aplicável.');$value=Decimal::valid($values[$key]);if(bccomp($value,'0',16)<0||($key==='valorServico'&&bccomp($value,'0',16)===0))throw new \InvalidArgumentException('Componente inválido: '.$key);$payload[$key]=$value;}
        $client=$this->client??new RtcClient('regular');if($client->regime!=='regular')throw new \InvalidArgumentException('Serviço de base exige o motor Regular.');
        $engine=$client->version();$response=$client->request('POST','/calculadora/nfse/base-calculo',$payload);
        if(!is_array($response)||!isset($response['baseCalculo']))throw new \RuntimeException('Motor não retornou a base; nenhum valor foi aplicado.');
        $base=Decimal::valid($response['baseCalculo']);if(bccomp($base,'0',16)<0)throw new \RuntimeException('Motor retornou base negativa; nenhum valor foi aplicado.');
        return ['baseCalculo'=>$base,'factDate'=>$date,'payload'=>$payload,'response'=>$response,'engine'=>$engine,'processedAt'=>date(DATE_ATOM),'trace'=>$client->last];
    }
    public static function remember(array $result):string {$id=bin2hex(random_bytes(16));$_SESSION['nfseBaseReceipts']??=[];$_SESSION['nfseBaseReceipts'][$id]=$result;if(count($_SESSION['nfseBaseReceipts'])>100)array_shift($_SESSION['nfseBaseReceipts']);return $id;}
    public static function attach(array $doc):array {
        foreach($doc['items'] as &$item){if(!isset($item['nfse'])||!is_array($item['nfse']))continue;$id=$item['nfse']['baseReceiptToken']??null;unset($item['nfse']['baseApuracaoOficial'],$item['nfse']['baseReceiptToken']);
            $receipt=is_string($id)?($_SESSION['nfseBaseReceipts'][$id]??null):null;
            if(!$receipt||($doc['operation']['model']??'')!=='91'||($doc['operation']['regime']??'')!=='regular'||($doc['operation']['factDate']??'')!==$receipt['factDate'])continue;
            $matches=true;foreach(['base'=>$receipt['baseCalculo'],'productValue'=>$receipt['payload']['valorServico'],'discount'=>$receipt['payload']['descontoIncondicional']] as $key=>$value)if(!isset($item[$key])||bccomp(Decimal::valid($item[$key]),$value,16)!==0)$matches=false;
            if($matches){$item['nfse']['baseReceiptToken']=$id;$item['nfse']['baseApuracaoOficial']=$receipt;}
        }unset($item);return $doc;
    }
}
