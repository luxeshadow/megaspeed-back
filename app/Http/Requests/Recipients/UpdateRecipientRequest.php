<?php

namespace App\Http\Requests\Recipients;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateRecipientRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('recipient'));

        return true;
    }

    public function rules(): array
    {
        return [
            'fullname' => ['sometimes', 'required', 'string', 'max:255'],
            'is_favorite' => ['sometimes', 'boolean'],
            'owner_id' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'Le nom complet du destinataire est obligatoire.',
            'fullname.string' => 'Le nom complet doit être une chaîne de caractères.',
            'fullname.max' => 'Le nom complet ne doit pas dépasser 255 caractères.',
            'is_favorite.boolean' => 'Le champ favori doit être un booléen.',
            'owner_id.prohibited' => 'Le propriétaire est automatiquement défini depuis votre compte.',
        ];
    }
}
