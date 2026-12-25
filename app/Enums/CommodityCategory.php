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

    /** Pilihan untuk isian select: nilai => label. */
    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn (self $case) => $case->label(), self::cases()),
        );
    }
}
