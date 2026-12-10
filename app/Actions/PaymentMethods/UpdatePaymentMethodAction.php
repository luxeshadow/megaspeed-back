<?php

namespace App\Actions\PaymentMethods;

use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class UpdatePaymentMethodAction
{
    public function execute(PaymentMethod $paymentMethod, array $data): PaymentMethod
    {
        $replaceLogo = array_key_exists('logo', $data);
        $path = null;

        if ($replaceLogo) {
            $path = $data['logo']?->store('payment-methods/logos', 'public');

            if ($path === false) {
                throw new RuntimeException('Impossible d’enregistrer le logo.');
            }

            $data['logo'] = $path;
        }

        $oldLogo = null;

        try {
            $paymentMethod = DB::transaction(function () use ($paymentMethod, $data, &$oldLogo): PaymentMethod {
                $paymentMethod = PaymentMethod::whereKey($paymentMethod->id)->lockForUpdate()->firstOrFail();
                $oldLogo = $paymentMethod->logo;
                $paymentMethod->update($data);

                return $paymentMethod->refresh();
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        if ($replaceLogo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return $paymentMethod;
    }
}
