<?php

namespace App\Http\Requests\Transfers;

use App\Enums\Transfers\TransferAmountLimitEnum;
use App\Models\Transfer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CreateDirectTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Transfer::class);

        return true;
    }

    public function rules(): array
    {
        return ['recipient_account_id' => ['required', 'integer', Rule::exists('recipient_accounts', 'id')->whereNull('deleted_at')],
            'send_amount' => ['required', 'numeric', 'gt:0', 'max:'.TransferAmountLimitEnum::MAX_AMOUNT->value, 'regex:/^\d{1,16}(\.\d{1,2})?$/'],
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')->whereNull('deleted_at')], ];
    }

    public function messages(): array
    {
        return [
            'send_amount.required' => 'Le montant est obligatoire.',
            'send_amount.max' => 'Le montant maximum par transfert est de '.TransferAmountLimitEnum::MAX_AMOUNT->value.' CAD.',
            'send_amount.gt' => 'Le montant doit être positif.',
            'send_amount.regex' => 'Le montant accepte au maximum deux décimales.',
            'recipient_account_id.exists' => 'Compte destinataire indisponible.',
            'payment_method_id.exists' => 'Méthode de paiement indisponible.',
        ];
    }
}
