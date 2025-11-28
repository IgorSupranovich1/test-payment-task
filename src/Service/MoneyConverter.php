<?php

declare(strict_types=1);

namespace App\Service;

final readonly class MoneyConverter
{
    private const SCALE = 100;

    public static function toCents(float $amount): int
    {
        return (int) number_format($amount * self::SCALE, 0, '.', '');
    }

    public static function fromCents(int $amount): float
    {
        return (float) number_format($amount / self::SCALE, 2, '.', '');
    }
}
