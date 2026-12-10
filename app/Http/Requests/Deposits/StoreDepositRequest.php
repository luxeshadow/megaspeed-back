<?php

namespace App\Http\Requests\Deposits;

use App\Enums\Deposits\DepositPurposeEnum;
use App\Models\Deposit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Deposit::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->whereNull('deleted_at')],
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,16}(\.\d{1,2})?$/'],
            'purpose' => ['sometimes', Rule::in([DepositPurposeEnum::WALLET->value])],
            'transfer_id' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method_id.required' => 'La méthode de paiement est obligatoire.',
            'payment_method_id.exists' => 'Cette méthode de paiement est indisponible.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.gt' => 'Le montant doit être supérieur à zéro.',
            'amount.regex' => 'Le montant accepte au maximum 16 chiffres entiers et 2 décimales.',
            'purpose.in' => 'Cette demande sert uniquement à alimenter le portefeuille.',
            'transfer_id.prohibited' => 'Cette demande ne doit pas contenir de transfert.',
        ];
    }
}
