<?php

namespace App\Http\Requests\ExchangeRates;

use Illuminate\Support\Facades\Gate;

class UpdateExchangeRateRequest extends StoreExchangeRateRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('exchange_rate'));

        return true;
    }

    public function rules(): array
    {
        return array_map(fn (array $rules): array => ['sometimes', ...$rules], parent::rules());
    }
}
