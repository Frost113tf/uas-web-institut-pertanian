<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\PreparesPublication;
use App\Http\Requests\Admin\Concerns\StoresImage;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    use PreparesPublication, StoresImage;

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'image' => $this->imageRules(),
            'is_published' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
