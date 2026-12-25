<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/** Untuk model yang punya kolom image_path. */
trait HasImage
{
    protected static function bootHasImage(): void
    {
        static::updated(function (self $model) {
            if ($model->wasChanged('image_path')) {
                self::deleteImage($model->getOriginal('image_path'));
            }
        });

        static::deleted(fn (self $model) => self::deleteImage($model->image_path));
    }

    /** Dipakai di tampilan sebagai $model->image_url. */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }

    private static function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::delete($path);
        }
    }
}
