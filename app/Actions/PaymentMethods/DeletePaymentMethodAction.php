<?php

namespace App\Actions\PaymentMethods;

use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeletePaymentMethodAction
{
    public function execute(PaymentMethod $paymentMethod): void
    {
        DB::transaction(function () use ($paymentMethod): void {
            $paymentMethod = PaymentMethod::whereKey($paymentMethod->id)->lockForUpdate()->firstOrFail();

            if ($paymentMethod->deposits()->exists()) {
                throw ValidationException::withMessages([
                    'paymentMethod' => ['Cette méthode de paiement est liée à un dépôt et ne peut pas être supprimée.'],
                ]);
            }

            $paymentMethod->delete();

        });

    }
}
