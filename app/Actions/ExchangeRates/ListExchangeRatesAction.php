<?php

namespace App\Actions\ExchangeRates;

use App\Models\ExchangeRate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListExchangeRatesAction
{
    public function execute(array $filters): LengthAwarePaginator
    {
        $query = ExchangeRate::query();

        foreach (['source_currency', 'destination_currency'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        return $query->orderBy('source_currency')->orderBy('destination_currency')->orderBy('id')
            ->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
