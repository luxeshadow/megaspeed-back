<?php

namespace App\Http\Requests\Recipients;

use App\Models\Recipient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreRecipientRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Recipient::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'fullname' => ['required', 'string', 'max:255'],
            'is_favorite' => ['sometimes', 'boolean'],
            'owner_id' => ['prohibited'],
            'accounts' => ['required', 'array', 'min:1'],
            'accounts.*' => ['required', 'array:operator_id,phone_number'],
            'accounts.*.operator_id' => ['required', 'integer', Rule::exists('operators', 'id')->whereNull('deleted_at')],
            'accounts.*.phone_number' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'accounts.required' => 'Au moins un compte destinataire est obligatoire.',
            'accounts.min' => 'Au moins un compte destinataire est obligatoire.',
            'accounts.*.operator_id.required' => 'Choisissez un opérateur pour chaque compte.',
            'accounts.*.operator_id.exists' => 'Cet opérateur est indisponible.',
            'accounts.*.phone_number.required' => 'Le numéro de téléphone est obligatoire pour chaque compte.',
            'fullname.required' => 'Le nom complet du destinataire est obligatoire.',
            'fullname.string' => 'Le nom complet doit être une chaîne de caractères.',
            'fullname.max' => 'Le nom complet ne doit pas dépasser 255 caractères.',
            'is_favorite.boolean' => 'Le champ favori doit être un booléen.',
            'owner_id.prohibited' => 'Le propriétaire est automatiquement défini depuis votre compte.',
        ];
    }
}
