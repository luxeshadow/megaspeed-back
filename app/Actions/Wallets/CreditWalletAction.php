<?php

namespace App\Actions\Wallets;

use App\Enums\WalletTransactions\WalletTransactionDirectionEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CreditWalletAction
{
    public function execute(Wallet $wallet,string $amount,WalletTransactionTypeEnum $type,): WalletTransaction {
        if (! preg_match('/^\d{1,16}(\.\d{1,2})?$/', $amount) || (float) $amount <= 0) {
            throw new InvalidArgumentException('Le montant doit être positif avec au maximum deux décimales.');
        }

        return DB::transaction(function () use ($wallet, $amount, $type): WalletTransaction {
            $lockedWallet = Wallet::whereKey($wallet->id)->lockForUpdate()->firstOrFail();
            $balanceBefore = $lockedWallet->balance;

            $lockedWallet->increment('balance', $amount);
            $lockedWallet->refresh();

            $transaction = $lockedWallet->transactions()->create([
                'reference' => Str::upper($type->value).'-'.Str::uuid(),
                'type' => $type,
                'direction' => WalletTransactionDirectionEnum::CREDIT,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $lockedWallet->balance,
            ]);

            $wallet->refresh();

            return $transaction;
        });
    }
}
