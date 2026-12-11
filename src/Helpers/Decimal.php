<?php
declare(strict_types=1);
namespace Rtc\Helpers;
final class Decimal {
    public static function valid(mixed $v): string {
        if ((!is_string($v) && !is_int($v)) || !preg_match('/^-?(?:0|[1-9]\d{0,29})(?:\.\d{1,16})?$/D', (string)$v)) throw new \InvalidArgumentException('Decimal inválido. Use texto com ponto decimal, até 30 inteiros e 16 casas.');
        return (string)$v;
    }
    public static function sum(array $values): ?string {
        if (!$values) return null;
        $total='0';
        foreach ($values as $v) { if ($v===null || $v==='') return null; $total=bcadd($total,self::valid($v),16); }
        return self::trim($total);
    }
    public static function trim(string $v): string { return str_contains($v,'.') ? (rtrim(rtrim($v,'0'),'.') ?: '0') : $v; }
    public static function diff(string $a,string $b): string {return self::trim(bcsub(self::valid($a),self::valid($b),16));}
    public static function percent(string $difference,string $original): ?string {
        return bccomp($original,'0',16)===0 ? null : self::trim(bcmul(bcdiv($difference,$original,16),'100',8));
    }
}
