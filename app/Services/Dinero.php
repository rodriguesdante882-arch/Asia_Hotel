<?php

namespace App\Services;

class Dinero
{
    /** La base guarda decimales; las operaciones de la aplicación usan céntimos enteros. */
    public static function centimos(string|int|float $importe): int
    {
        [$soles, $fraccion] = array_pad(explode('.', (string) $importe, 2), 2, '');
        return (int) $soles * 100 + (int) substr(str_pad($fraccion, 2, '0'), 0, 2);
    }

    public static function decimal(int $centimos): string
    {
        return number_format($centimos / 100, 2, '.', '');
    }

    public static function soles(int $centimos): string
    {
        return 'S/ '.number_format($centimos / 100, 2, '.', ',');
    }
}
