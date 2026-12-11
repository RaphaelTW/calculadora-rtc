<?php
declare(strict_types=1);
namespace Rtc\Helpers;
final class Csv {
    public static function safeCell(mixed $v): string {
        $s=(string)$v;
        return preg_match('/^[\x00-\x20]*[=+@\-]/u',$s) || preg_match('/^[\t\r\n]/',$s) ? "'".$s : $s;
    }
}
