<?php

namespace App\Http\Requests\ExchangeRates;

use App\Models\ExchangeRate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;

class StoreExchangeRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', ExchangeRate::class);

        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['source_currency', 'destination_currency'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => Str::upper(trim($this->input($field)))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'source_currency' => ['required', 'string', 'regex:/^[A-Z]{3}$/'],
            'destination_currency' => ['required', 'string', 'regex:/^[A-Z]{3}$/'],
            'rate' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,12}(\.\d{1,6})?$/'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $exchangeRate = $this->route('exchange_rate');
            $source = $this->input('source_currency', $exchangeRate?->source_currency);
            $destination = $this->input('destination_currency', $exchangeRate?->destination_currency);

            if ($source === $destination) {
                $validator->errors()->add('destination_currency', 'Les deux devises doivent être différentes.');

                return;
            }

            $query = ExchangeRate::withTrashed()
                ->where('source_currency', $source)
                ->where('destination_currency', $destination);

            if ($exchangeRate) {
                $query->where('id', '!=', $exchangeRate->id);
            }

            if ($query->exists()) {
                $validator->errors()->add('destination_currency', 'Un taux existe déjà pour cette paire de devises.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'source_currency.required' => 'La devise source est obligatoire.',
            'source_currency.regex' => 'La devise source doit contenir 3 lettres.',
            'destination_currency.required' => 'La devise destination est obligatoire.',
            'destination_currency.regex' => 'La devise destination doit contenir 3 lettres.',
            'rate.required' => 'Le taux est obligatoire.',
            'rate.numeric' => 'Le taux doit être un nombre.',
            'rate.gt' => 'Le taux doit être supérieur à zéro.',
            'rate.regex' => 'Le taux accepte au maximum 12 chiffres entiers et 6 décimales.',
        ];
    }
}
