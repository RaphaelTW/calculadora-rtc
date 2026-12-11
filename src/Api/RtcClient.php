<?php
declare(strict_types=1);
namespace Rtc\Api;
use Rtc\Helpers\Json;
use Rtc\Services\Settings;
class RtcClient {
    public readonly Contract $contract;
    public array $last=[];
    public function __construct(public readonly string $regime, private ?array $settings=null) { $this->settings??=Settings::get(); $this->contract=new Contract($regime); }
    public function request(string $method,string $path,?array $payload=null,array $query=[],?string $raw=null): mixed {
        $op=$this->contract->endpoint($method,$path);
        $known=[];
        foreach($op['parameters']??[] as $p)if(($p['in']??'')==='query'){
            $known[]=$p['name'];
            if(($p['required']??false)&&!isset($query[$p['name']]))throw new \InvalidArgumentException('Parâmetro obrigatório: '.$p['name']);
            if(isset($query[$p['name']]))$this->contract->convert($query[$p['name']],$p['schema'],'query.'.$p['name']);
        }
        if(array_diff(array_keys($query),$known))throw new \InvalidArgumentException('Parâmetro de consulta não documentado.');
        if($payload!==null) {
            $schema=$op['requestBody']['content']['application/json']['schema']??throw new \InvalidArgumentException('Payload JSON não documentado.');
            $raw=Json::encode($this->contract->convert($payload,$schema));
        }
        $base=$this->settings[$this->regime.'_url']; Settings::url($base);
        $url=$base.$path.($query?'?'.http_build_query($query):'');
        $headers=[];$body='';
        $ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_RETURNTRANSFER=>false,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>(int)$this->settings['timeout'],CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTP|CURLPROTO_HTTPS,CURLOPT_PROXY=>'',CURLOPT_RESOLVE=>[(parse_url($base,PHP_URL_HOST)).':'.(parse_url($base,PHP_URL_PORT)??(str_starts_with($base,'https')?443:80)).':127.0.0.1'],CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>['Accept: application/json, application/xml','Content-Type: '.($payload!==null?'application/json':'application/xml')],CURLOPT_HEADERFUNCTION=>function($ch,$h)use(&$headers){$p=explode(':',$h,2);if(count($p)===2)$headers[strtolower(trim($p[0]))]=trim($p[1]);return strlen($h);},CURLOPT_WRITEFUNCTION=>function($ch,$data)use(&$body){if(strlen($body)+strlen($data)>20000000)return 0;$body.=$data;return strlen($data);}]);
        if($raw!==null) curl_setopt($ch,CURLOPT_POSTFIELDS,$raw);
        $ok=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_RESPONSE_CODE); $error=curl_error($ch); curl_close($ch);
        $this->last=['method'=>$method,'path'=>$path,'query'=>$query,'payload'=>$payload,'requestRaw'=>$raw,'responseRaw'=>$body,'status'=>$status,'headers'=>$headers,'time'=>date(DATE_ATOM)];
        // Logs técnicos não guardam payload, documentos ou mensagens potencialmente identificáveis.
        file_put_contents(ROOT.'/logs/http.jsonl',json_encode(['regime'=>$this->regime,'path'=>$path,'method'=>$method,'status'=>$status,'bytes'=>strlen($body),'time'=>date(DATE_ATOM)])."\n",FILE_APPEND|LOCK_EX);
        if($ok===false) throw new \RuntimeException('Motor oficial indisponível; cálculo não realizado. '.($error?'Falha de conexão ou timeout.':''));
        $isJson=str_contains($headers['content-type']??'','json');
        $result=$isJson ? Json::decode($body) : $body;
        if($status<200||$status>=300) throw new \RuntimeException('Motor oficial HTTP '.$status.': '.(is_array($result)?($result['detail']??$result['title']??'Consulte a resposta na memória de cálculo.'):'Resposta inesperada.'));
        return $result;
    }
    public function version(): array {
        $r=$this->request('GET',$this->regime==='regular'?'/calculadora/dados-abertos/versao':'/versao');
        if(!is_array($r)||empty($r['versaoApp'])) throw new \RuntimeException('Resposta de versão incompatível.'); return $r;
    }
}
