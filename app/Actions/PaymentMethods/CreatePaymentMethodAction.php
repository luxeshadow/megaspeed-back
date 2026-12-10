<?php

namespace App\Actions\PaymentMethods;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class CreatePaymentMethodAction
{
    public function execute(User $owner, array $data): PaymentMethod
    {
        $data['owner_id'] = $owner->id;
        $logo = $data['logo'] ?? null;
        unset($data['logo']);
        $path = $logo?->store('payment-methods/logos', 'public');

        if ($path === false) {
            throw new RuntimeException('Impossible d’enregistrer le logo.');
        }

        $data['logo'] = $path;

        try {
            return DB::transaction(fn (): PaymentMethod => PaymentMethod::create($data)->refresh());
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }
    }
}
