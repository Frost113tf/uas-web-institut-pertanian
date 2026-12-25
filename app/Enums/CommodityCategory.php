<?php

namespace App\Enums;

enum CommodityCategory: string
{
    case Pangan = 'pangan';
    case Hortikultura = 'hortikultura';
    case Perkebunan = 'perkebunan';
    case Biofarmaka = 'biofarmaka';

    public function label(): string
    {
        return match ($this) {
            self::Pangan => 'Tanaman pangan',
            self::Hortikultura => 'Hortikultura',
            self::Perkebunan => 'Perkebunan',
            self::Biofarmaka => 'Tanaman obat',
        };
    }
}
