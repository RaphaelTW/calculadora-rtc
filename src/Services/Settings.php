<?php
declare(strict_types=1);
namespace Rtc\Services;
final class Settings {
    public static function get(): array { return array_replace(require ROOT.'/config/config.example.php',is_file(ROOT.'/config/local.php') ? require ROOT.'/config/local.php' : []); }
    public static function datasetReference(): string {
        $file=ROOT.'/tools/official/regular/calculadora/db/calculadora-pro.db';
        return is_file($file)?hash_file('sha256',$file):'artefato-local-nao-identificado';
    }
    public static function save(array $v): array {
        $s=self::get();
        foreach(['regular_url','simples_url'] as $key) if(isset($v[$key])) {$s[$key]=rtrim((string)$v[$key],'/'); self::url($s[$key]);}
        foreach(['timeout'=>[2,120],'max_upload_mb'=>[1,20],'max_items'=>[1,10000]] as $key=>$range) if(isset($v[$key])) {
            if(!ctype_digit((string)$v[$key]) || (int)$v[$key]<$range[0] || (int)$v[$key]>$range[1]) throw new \InvalidArgumentException('Configuração fora dos limites: '.$key);
            $s[$key]=(int)$v[$key];
        }
        $tmp=ROOT.'/config/local-'.bin2hex(random_bytes(5)).'.tmp';
        file_put_contents($tmp,"<?php\nreturn ".var_export($s,true).";\n",LOCK_EX);
        rename($tmp,ROOT.'/config/local.php'); return $s;
    }
    public static function url(string $url): void {
        $p=parse_url($url);
        if(!$p || !in_array($p['scheme']??'', ['http','https'],true) || !in_array($p['host']??'',['127.0.0.1','localhost'],true) || isset($p['user'],$p['pass']) || isset($p['user']) || isset($p['query']) || isset($p['fragment']) || !preg_match('#^/[a-zA-Z0-9/_-]*$#D',$p['path']??'/')) throw new \InvalidArgumentException('URL permitida somente para motor local (127.0.0.1 ou localhost), sem credenciais ou parâmetros.');
    }
}
