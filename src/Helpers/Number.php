<?php
declare(strict_types=1);
namespace Rtc\Helpers;
final class Number { public readonly string $value; public function __construct(string|int $v) {$this->value=Decimal::valid($v);} }
