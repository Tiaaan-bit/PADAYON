<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('user')?->id)],

            'phone' => ['nullable', 'string', 'starts_with:09', 'digits_between:10,11', Rule::unique('users', 'phone')->ignore($this->route('user')?->id)],

            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->symbols()],
        ];
    }
}
