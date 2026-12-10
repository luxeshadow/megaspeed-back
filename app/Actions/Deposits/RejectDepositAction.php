<?php

namespace App\Actions\Deposits;

use App\Enums\Deposits\DepositStatusEnum;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class RejectDepositAction
{
    public function execute(User $admin, Deposit $deposit): Deposit
    {
        Gate::forUser($admin)->authorize('reject', $deposit);

        return DB::transaction(function () use ($deposit): Deposit {
            $deposit = Deposit::whereKey($deposit->id)->lockForUpdate()->firstOrFail();

            if ($deposit->status === DepositStatusEnum::REJECTED) {
                return $deposit;
            }

            if ($deposit->status !== DepositStatusEnum::PENDING) {
                throw ValidationException::withMessages([
                    'deposit' => ['Seul un dépôt en attente peut être annulé.'],
                ]);
            }

            $deposit->update(['status' => DepositStatusEnum::REJECTED]);

            return $deposit;
        });
    }
}
