<?php

namespace App\Http\Requests\Recipients;

use App\Models\Recipient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ListRecipientsRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewAny', Recipient::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'is_favorite' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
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
