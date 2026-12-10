<?php

namespace App\Http\Requests\Deposits;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CompleteDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('complete', $this->route('deposit'));

        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('payment_method_reference'))) {
            $this->merge(['payment_method_reference' => Str::upper(trim($this->input('payment_method_reference')))]);
        }
    }

    public function rules(): array
    {
        $deposit = $this->route('deposit');

        return [
            'payment_method_reference' => [
                'required', 'string', 'max:255',
                Rule::unique('deposits', 'payment_method_reference')
                    ->where('payment_method_id', $deposit->payment_method_id)->ignore($deposit),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method_reference.required' => 'La référence du virement reçu est obligatoire.',
            'payment_method_reference.unique' => 'Cette référence de paiement a déjà été utilisée.',
        ];
    }
}
