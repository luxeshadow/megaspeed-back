<?php

namespace App\Actions\ExchangeRates;

use App\Models\ExchangeRate;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

class CreateExchangeRateAction
{
    public function execute(User $owner, array $data): ExchangeRate
    {
        $data['owner_id'] = $owner->id;

        try {
            return ExchangeRate::create($data)->refresh();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'destination_currency' => ['Un taux existe déjà pour cette paire de devises.'],
            ]);
        }
    }
}
