<?php

namespace App\Domain\Accounting;

use Illuminate\Validation\ValidationException;

final class Money
{
    public static function parse(mixed $value): string
    {
        if (! is_string($value) || ! preg_match('/^\d{1,14}(\.\d{1,2})?$/D', $value)) {
            throw ValidationException::withMessages(['amount' => 'Use a nonnegative amount with at most 14 whole digits and two decimal places.']);
        }

        return bcadd($value, '0', 2);
    }

    public static function add(string $a, string $b): string
    {
        return bcadd($a, $b, 2);
    }

    public static function sub(string $a, string $b): string
    {
        return bcsub($a, $b, 2);
    }

    public static function format(string $n): string
    {
        $negative = bccomp($n, '0', 2) < 0;
        $v = ltrim($n, '-');
        [$a,$b] = explode('.', bcadd($v, '0', 2));
        $a = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $a) ?? $a;

        return ($negative ? '(' : '').$a.'.'.$b.($negative ? ')' : '');
    }
}
