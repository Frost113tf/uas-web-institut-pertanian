<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower($this->string('email')->trim())]);
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::enum(UserRole::class)],
            // Saat mengubah akun, password yang dikosongkan berarti tidak diganti.
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /** Admin tidak boleh menurunkan role-nya sendiri, supaya selalu ada admin yang bisa masuk. */
    public function after(): array
    {
        return [function (Validator $validator) {
            $editsSelf = $this->user()->is($this->route('user'));

            if ($editsSelf && $this->input('role') !== UserRole::Admin->value) {
                $validator->errors()->add('role', 'Anda tidak dapat menurunkan role akun sendiri.');
            }
        }];
    }
}
