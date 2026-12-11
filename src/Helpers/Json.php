<?php
declare(strict_types=1);
namespace Rtc\Helpers;
final class Json {
    // Quote numeric tokens before decoding: even 0.1000000000000001 stays exact.
    public static function decode(string $json): mixed {
        $out='';$len=strlen($json);$inside=false;$escaped=false;
        for($i=0;$i<$len;$i++){
            $ch=$json[$i];
            if($inside){$out.=$ch;if($escaped)$escaped=false;elseif($ch==='\\')$escaped=true;elseif($ch==='"')$inside=false;continue;}
            if($ch==='"'){$inside=true;$out.=$ch;continue;}
            if($ch==='-'||ctype_digit($ch)){
                if(!preg_match('/\G-?(?:0|[1-9]\d*)(?:\.\d+)?(?:[eE][+-]?\d+)?/A',$json,$m,0,$i))throw new \InvalidArgumentException('Número JSON inválido.');
                $v=$m[0];$i+=strlen($v)-1;
                if(strpbrk($v,'eE')!==false)$v=self::expand($v);
                $out.=json_encode($v,JSON_THROW_ON_ERROR);continue;
            }
            $out.=$ch;
        }
        return json_decode($out,true,100,JSON_THROW_ON_ERROR);
    }
    private static function expand(string $v): string {
        preg_match('/^(-?)(\d+)(?:\.(\d+))?[eE]([+-]?\d+)$/D',$v,$m);
        $e=(int)$m[4]; if(abs($e)>100) throw new \InvalidArgumentException('Expoente JSON excede limite.');
        $digits=$m[2].($m[3]??''); $pos=strlen($m[2])+$e;
        if($pos<=0) return $m[1].'0.'.str_repeat('0',-$pos).$digits;
        if($pos>=strlen($digits)) return $m[1].$digits.str_repeat('0',$pos-strlen($digits));
        return $m[1].substr($digits,0,$pos).'.'.substr($digits,$pos);
    }
    public static function encode(mixed $value): string {
        if($value instanceof Number) return $value->value;
        if(is_float($value)) throw new \InvalidArgumentException('Float não permitido no modelo fiscal.');
        if(is_array($value)) {
            $parts=[]; foreach($value as $k=>$v) $parts[]=(array_is_list($value)?'':json_encode((string)$k,JSON_THROW_ON_ERROR).':').self::encode($v);
            return (array_is_list($value)?'[':'{').implode(',',$parts).(array_is_list($value)?']':'}');
        }
        return json_encode($value,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    }
}
