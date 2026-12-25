<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'level' => ['required', 'string', 'max:50'],
            'accreditation' => ['required', 'string', 'max:50'],
            'head_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
        ];
    }
}
