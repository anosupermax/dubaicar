<?php

namespace App\Services;

class Money
{
    public static function toKobo(float|int|string $naira): int
    {
        return (int) round(((float) $naira) * 100);
    }

    public static function toNaira(int $kobo): string
    {
        return number_format($kobo / 100, 2);
    }

    public static function format(int $kobo): string
    {
        return '₦' . number_format($kobo / 100, 2);
    }
}
