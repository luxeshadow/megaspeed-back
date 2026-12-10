<?php

namespace App\Http\Requests\ExchangeRates;

use App\Models\ExchangeRate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ListExchangeRatesRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewAny', ExchangeRate::class);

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
            'source_currency' => ['sometimes', 'string', 'regex:/^[A-Z]{3}$/'],
            'destination_currency' => ['sometimes', 'string', 'regex:/^[A-Z]{3}$/'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
