<?php

namespace App\Http\Requests\Admin\Concerns;

trait StoresImage
{
    protected function imageRules(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }

    /** Data yang lolos validasi. Jika ada foto baru, fotonya disimpan dan path-nya disertakan. */
    public function dataWithImage(string $folder): array
    {
        $data = $this->safe()->except('image');

        if ($this->hasFile('image')) {
            $data['image_path'] = $this->file('image')->store($folder);
        }

        return $data;
    }
}
