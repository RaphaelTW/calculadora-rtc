<?php
declare(strict_types=1);
namespace Rtc\Services;

final class EngineUpdates {
    public const SOURCES=[
        'regular'=>'https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/api/calculadora/dados-abertos/versao',
        'simples'=>'https://consumo.tributos.gov.br/servico/calcular-tributos-consumo/api-simples-nacional/versao',
    ];
    public function __construct(private ?\Closure $fetch=null,private ?string $cacheFile=null){}
    public static function compare(?string $installed,?string $published):string {
        if(!$installed||!$published)return 'unknown';
        if($installed===$published)return 'same';
        if(!preg_match('/^(\d+\.\d+\.\d+)(?:-[A-Za-z0-9.]+)?$/D',$installed,$a)||!preg_match('/^(\d+\.\d+\.\d+)(?:-[A-Za-z0-9.]+)?$/D',$published,$b))return 'unknown';
        $cmp=version_compare($b[1],$a[1]);return $cmp>0?'newer':($cmp<0?'local_ahead':'different_revision');
    }
    public function check():array {
        $file=$this->cacheFile??ROOT.'/storage/engine-updates.json';$cached=is_file($file)?json_decode((string)file_get_contents($file),true):null;
        if(is_array($cached)&&isset($cached['attemptedAt'],$cached['engines'])&&time()-(int)$cached['attemptedAt']<(!empty($cached['ok'])?21600:300))return $cached;
        $out=['attemptedAt'=>time(),'checkedAt'=>date(DATE_ATOM),'ok'=>true,'engines'=>[]];
        foreach(self::SOURCES as $regime=>$url){try{
            (new \Rtc\Api\Contract($regime))->endpoint('GET',$regime==='regular'?'/calculadora/dados-abertos/versao':'/versao');
            $data=$this->fetch?($this->fetch)($regime):self::fetch($url);
            if(!is_array($data)||!is_string($data['versaoApp']??null)||!preg_match('/^\d+\.\d+\.\d+(?:-[A-Za-z0-9.]+)?$/D',$data['versaoApp'])||strlen($data['versaoApp'])>80)throw new \RuntimeException('Metadados incompatíveis.');
            $out['engines'][$regime]=['available'=>true,'version'=>$data['versaoApp'],'source'=>$url];
        }catch(\Throwable){$out['ok']=false;$out['engines'][$regime]=['available'=>false,'version'=>null,'source'=>$url];}}
        $tmp=$file.'.'.bin2hex(random_bytes(4)).'.tmp';if(file_put_contents($tmp,json_encode($out,JSON_UNESCAPED_SLASHES),LOCK_EX)!==false){if(!rename($tmp,$file))@unlink($tmp);}return $out;
    }
    private static function fetch(string $url):array {
        // Apenas GET público em duas URLs fixas: sem parâmetros locais, cookies ou documentos.
        $body='';$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>false,CURLOPT_CONNECTTIMEOUT=>2,CURLOPT_TIMEOUT=>4,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>['Accept: application/json'],CURLOPT_WRITEFUNCTION=>static function($ch,$part)use(&$body){if(strlen($body)+strlen($part)>16384)return 0;$body.=$part;return strlen($part);}]);
        $ok=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);
        if($ok===false||$code!==200)throw new \RuntimeException('Consulta indisponível.');
        $data=json_decode($body,true,16,JSON_THROW_ON_ERROR);if(!is_array($data))throw new \RuntimeException('Resposta inválida.');return $data;
    }
}
