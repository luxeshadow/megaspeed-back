<?php

namespace App\Actions\ExchangeRates;

use App\Models\ExchangeRate;

class DeleteExchangeRateAction
{
    public function execute(ExchangeRate $exchangeRate): void
    {
        $exchangeRate->delete();
    }
}
