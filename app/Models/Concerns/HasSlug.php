<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Membuat slug unik saat data ditambah. Slug tidak ikut berubah saat
 * nama atau judul diubah, supaya tautan lama tetap berfungsi.
 */
trait HasSlug
{
    /** Kolom yang menjadi sumber slug, contoh: 'name'. */
    abstract protected function slugSource(): string;

    protected static function bootHasSlug(): void
    {
        static::creating(function (self $model) {
            $model->slug = static::uniqueSlug($model->{$model->slugSource()});
        });
    }

    private static function uniqueSlug(string $text): string
    {
        // Judul yang hanya berisi simbol tidak menghasilkan slug, jadi diberi teks acak.
        $base = Str::slug($text) ?: Str::lower(Str::random(8));
        $slug = $base;

        for ($number = 2; static::where('slug', $slug)->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }
}
