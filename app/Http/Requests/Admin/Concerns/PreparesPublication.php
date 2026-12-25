<?php

namespace App\Http\Requests\Admin\Concerns;

trait PreparesPublication
{
    /** Konten yang diterbitkan tanpa tanggal terbit dianggap terbit sekarang. */
    protected function prepareForValidation(): void
    {
        if ($this->boolean('is_published') && blank($this->input('published_at'))) {
            $this->merge(['published_at' => now()->format('Y-m-d H:i:s')]);
        }
    }
}
