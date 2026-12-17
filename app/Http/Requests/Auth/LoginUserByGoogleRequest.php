<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LoginUserByGoogleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('referral_code'))) {
            $this->merge(['referral_code' => Str::upper(trim($this->input('referral_code')))]);
        }
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'has_accepted_policy' => ['sometimes', 'boolean'],
            'referral_code' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'Le token Google est obligatoire.',
            'token.string' => 'Le token Google doit être une chaîne de caractères.',
            'referral_code.string' => 'Le code de parrainage doit être une chaîne de caractères.',
        ];
    }
}
