<?php

namespace App\Enums;

enum GrowthStatus: string
{
    case Pembibitan = 'pembibitan';
    case Tumbuh = 'tumbuh';
    case SiapPanen = 'siap_panen';
    case SelesaiPanen = 'selesai_panen';

    public function label(): string
    {
        return match ($this) {
            self::Pembibitan => 'Pembibitan',
            self::Tumbuh => 'Masa tumbuh',
            self::SiapPanen => 'Siap panen',
            self::SelesaiPanen => 'Selesai panen',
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
