<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'value',
])]
class Setting extends Model
{
    public const KEYS = [
        'hero_title', 'hero_text', 'rector_name', 'welcome_title', 'welcome_quote', 'welcome_body',
        'vision', 'mission', 'address', 'email', 'phone',
    ];

    /** Semua pengaturan sebagai array. Kunci yang belum diisi bernilai teks kosong. */
    public static function values(): array
    {
        return array_merge(array_fill_keys(self::KEYS, ''), self::pluck('value', 'key')->all());
    }
}
