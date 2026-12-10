<?php

namespace App\Http\Requests\Operators;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateOperatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('operator'));

        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => Str::upper(trim($this->input('code')))]);
        }
    }

    public function rules(): array
    {
        return [
            'country_id' => ['sometimes', 'required', 'integer', 'exists:countries,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'alpha_dash', 'max:255', Rule::unique('operators', 'code')->ignore($this->route('operator'))],
            'logo' => ['sometimes', 'nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'status' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'country_id.required' => 'Le pays est obligatoire.',
            'country_id.exists' => 'Le pays sélectionné n’existe pas.',
            'name.required' => 'Le nom de l’opérateur est obligatoire.',
            'code.required' => 'Le code de l’opérateur est obligatoire.',
            'code.alpha_dash' => 'Le code doit contenir des lettres, chiffres, tirets ou underscores.',
            'code.unique' => 'Ce code d’opérateur est déjà utilisé.',
            'logo.image' => 'Le logo doit être une image.',
            'logo.mimes' => 'Le logo doit être au format PNG, JPG ou WebP.',
            'logo.max' => 'Le logo ne doit pas dépasser 2 Mo.',
            'status.boolean' => 'Le statut doit valoir 0 ou 1.',
        ];
    }
}
