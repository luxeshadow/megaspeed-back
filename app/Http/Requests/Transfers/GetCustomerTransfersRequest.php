<?php

namespace App\Http\Requests\Transfers;

use App\Models\Transfer;
use Illuminate\Support\Facades\Gate;

class GetCustomerTransfersRequest extends ListTransfersRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewCustomer', Transfer::class);

        return true;
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'credential' => ['required', 'string', 'max:255'],
        ]);
    }

    public function messages(): array
    {
        return ['credential.required' => 'Le username ou l’adresse e-mail du client est obligatoire.'];
    }
}
