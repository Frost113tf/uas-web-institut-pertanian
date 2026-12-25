<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_text' => ['required', 'string', 'max:300'],
            'rector_name' => ['required', 'string', 'max:150'],
            'welcome_title' => ['required', 'string', 'max:150'],
            'welcome_quote' => ['required', 'string', 'max:500'],
            'welcome_body' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
        ];
    }
}
