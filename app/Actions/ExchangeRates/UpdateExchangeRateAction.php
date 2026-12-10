<?php

namespace App\Actions\ExchangeRates;

use App\Models\ExchangeRate;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateExchangeRateAction
{
    public function execute(ExchangeRate $exchangeRate, array $data): ExchangeRate
    {
        try {
            return DB::transaction(function () use ($exchangeRate, $data): ExchangeRate {
                $exchangeRate = ExchangeRate::whereKey($exchangeRate->id)->lockForUpdate()->firstOrFail();
                $source = $data['source_currency'] ?? $exchangeRate->source_currency;
                $destination = $data['destination_currency'] ?? $exchangeRate->destination_currency;

                if ($source === $destination) {
                    throw ValidationException::withMessages([
                        'destination_currency' => ['Les deux devises doivent être différentes.'],
                    ]);
                }

                $exchangeRate->update($data);

                return $exchangeRate->refresh();
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'destination_currency' => ['Un taux existe déjà pour cette paire de devises.'],
            ]);
        }
    }
}
