<?php
declare(strict_types=1);
namespace Rtc\Api;
use Rtc\Helpers\{Json,Number,Decimal};
final class Contract {
    public readonly array $spec;
    public function __construct(public readonly string $regime) {
        $file=ROOT.'/docs/openapi/local-'.($regime==='regular'?'regular':'simples').'.json';
        if(!is_file($file)) $file=ROOT.'/docs/openapi/'.($regime==='regular'?'api':'api-simples-nacional').'.json';
        $this->spec=Json::decode(file_get_contents($file));
    }
    public function endpoint(string $method,string $path): array {
        if(!preg_match('#^/[A-Za-z0-9/_-]+$#D',$path))throw new \InvalidArgumentException('Caminho de API inválido.');
        $op=$this->spec['paths'][$path][strtolower($method)]??null;
        if(!$op)foreach($this->spec['paths'] as $template=>$ops){
            if(!isset($ops[strtolower($method)])||!str_contains($template,'{'))continue;
            $regex=preg_replace('/\\\\\{[A-Za-z0-9_]+\\\\\}/','([^/]+)',preg_quote($template,'~'));
            if(preg_match('~^'.$regex.'$~D',$path,$matches)){
                $op=$ops[strtolower($method)];$i=1;
                foreach($op['parameters']??[] as $p)if(($p['in']??'')==='path')$this->convert(rawurldecode($matches[$i++]??''),$p['schema'],'path.'.$p['name']);
                break;
            }
        }
        if(!$op) throw new \InvalidArgumentException('Endpoint ausente no contrato verificado.'); return $op;
    }
    public function schema(string $name): array {return $this->spec['components']['schemas'][$name]??throw new \InvalidArgumentException('Schema desconhecido: '.$name);}
    public function convert(mixed $v,array $schema,string $at='$'): mixed {
        if(isset($schema['$ref'])) $schema=array_replace($schema,$this->schema(basename($schema['$ref'])));
        if($v===null) { if(in_array('null',(array)($schema['type']??[]),true)) return null; throw new \InvalidArgumentException($at.': nulo não permitido.'); }
        $type=$schema['type']??(isset($schema['properties'])?'object':null);
        if(is_array($type)) $type=array_values(array_diff($type,['null']))[0]??null;
        if($type==='object') {
            if(!is_array($v) || ($v && array_is_list($v))) throw new \InvalidArgumentException($at.': objeto obrigatório.');
            foreach($schema['required']??[] as $key) if(!isset($v[$key]) || $v[$key]==='') throw new \InvalidArgumentException($at.'.'.$key.': obrigatório.');
            $out=[]; foreach($v as $k=>$val) {
                if(!isset($schema['properties'][$k])) throw new \InvalidArgumentException($at.'.'.$k.': campo não documentado.');
                $out[$k]=$this->convert($val,$schema['properties'][$k],$at.'.'.$k);
            } return $out ?: new \stdClass();
        }
        if($type==='array') {
            if(!is_array($v)||!array_is_list($v)||count($v)<(int)($schema['minItems']??0)) throw new \InvalidArgumentException($at.': lista inválida.');
            return array_map(fn($x)=>$this->convert($x,$schema['items'],$at.'[]'),$v);
        }
        if($type==='number'||$type==='integer') {
            $s=Decimal::valid($v);
            if($type==='integer'&&!preg_match('/^-?\d+$/D',$s)) throw new \InvalidArgumentException($at.': inteiro exigido.');
            foreach(['minimum'=>-1,'maximum'=>1] as $key=>$direction) if(isset($schema[$key])&&bccomp($s,(string)$schema[$key],16)===$direction) throw new \InvalidArgumentException($at.': fora dos limites.');
            return new Number($s);
        }
        if($type==='string') {
            if(!is_string($v)) throw new \InvalidArgumentException($at.': texto exigido.');
            if(strlen($v)<(int)($schema['minLength']??0)||strlen($v)>(int)($schema['maxLength']??1000000)) throw new \InvalidArgumentException($at.': tamanho inválido.');
            if(isset($schema['pattern']) && !preg_match('~^(?:'.str_replace('~','\\~',$schema['pattern']).')$~D',$v)) throw new \InvalidArgumentException($at.': formato inválido.');
            if(($schema['format']??'')==='date' && !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$v)) throw new \InvalidArgumentException($at.': data inválida.');
        }
        if($type==='boolean'&&!is_bool($v)) throw new \InvalidArgumentException($at.': booleano exigido.');
        if(isset($schema['enum'])&&!in_array($v,$schema['enum'],true)) throw new \InvalidArgumentException($at.': opção inválida.');
        return $v;
    }
}
