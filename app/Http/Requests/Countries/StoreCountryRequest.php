<?php

namespace App\Http\Requests\Countries;

use App\Models\Country;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class StoreCountryRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Country::class);

        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['code', 'currency'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => Str::upper(trim($this->input($field)))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'regex:/^[A-Z]{2}$/', 'unique:countries,code'],
            'currency' => ['required', 'string', 'regex:/^[A-Z]{3}$/'],
            'phone_code' => ['required', 'string', 'regex:/^\+?[0-9]{1,6}$/'],
            'flag' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'status' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du pays est obligatoire.',
            'code.required' => 'Le code du pays est obligatoire.',
            'code.regex' => 'Le code du pays doit contenir 2 lettres.',
            'code.unique' => 'Ce code de pays est déjà utilisé.',
            'currency.required' => 'La devise est obligatoire.',
            'currency.regex' => 'La devise doit contenir 3 lettres.',
            'phone_code.required' => 'L’indicatif téléphonique est obligatoire.',
            'phone_code.regex' => 'L’indicatif téléphonique est invalide.',
            'flag.image' => 'Le drapeau doit être une image.',
            'flag.mimes' => 'Le drapeau doit être au format PNG, JPG ou WebP.',
            'flag.max' => 'Le drapeau ne doit pas dépasser 2 Mo.',
            'status.boolean' => 'Le statut doit valoir 0 ou 1.',
        ];
    }
}
