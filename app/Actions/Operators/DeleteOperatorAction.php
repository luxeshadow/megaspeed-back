<?php

namespace App\Actions\Operators;

use App\Models\Operator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteOperatorAction
{
    public function execute(Operator $operator): void
    {
        DB::transaction(function () use ($operator): void {
            $operator = Operator::whereKey($operator->id)->lockForUpdate()->firstOrFail();

            if ($operator->recipientAccounts()->exists()) {
                throw ValidationException::withMessages([
                    'operator' => ['Cet opérateur est lié à un compte bénéficiaire. Désactivez-le au lieu de le supprimer.'],
                ]);
            }

            $operator->delete();

        });

    }
}
