<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreUserRequest extends FormRequest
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
            'fullname' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'has_accepted_policy' => ['required', 'boolean', 'accepted'],
            'referral_code' => ['nullable', 'string', 'max:255', 'exists:users,referral_code'],
        ];
    }

    public function messages(): array
    {
        return [
            'has_accepted_policy.required' => 'Vous devez accepter la politique de confidentialité.',
            'has_accepted_policy.accepted' => 'Vous devez accepter la politique de confidentialité.',
            'fullname.required' => 'Le nom complet est obligatoire.',
            'username.required' => 'Le nom d’utilisateur est obligatoire.',
            'username.alpha_dash' => 'Le nom d’utilisateur doit contenir uniquement des lettres, des chiffres, des tirets ou des underscores.',
            'username.unique' => 'Ce nom d’utilisateur est déjà utilisé.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail n’est pas valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'referral_code.exists' => 'Ce code de parrainage est invalide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ];
    }
}
