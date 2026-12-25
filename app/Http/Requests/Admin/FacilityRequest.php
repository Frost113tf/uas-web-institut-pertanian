<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\StoresImage;
use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
{
    use StoresImage;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'image' => $this->imageRules(),
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }
}
