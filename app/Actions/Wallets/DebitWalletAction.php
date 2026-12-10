<?php

namespace App\Actions\Wallets;

use App\Enums\WalletTransactions\WalletTransactionDirectionEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DebitWalletAction
{
    public function execute(Wallet $wallet, string $amount, WalletTransactionTypeEnum $type): WalletTransaction
    {
        if (! preg_match('/^\d{1,16}(\.\d{1,2})?$/', $amount) || bccomp($amount, '0', 2) <= 0) {
            throw ValidationException::withMessages(['amount' => ['Le montant doit être positif avec au maximum deux décimales.']]);
        }

        return DB::transaction(function () use ($wallet, $amount, $type): WalletTransaction {
            $lockedWallet = Wallet::whereKey($wallet->id)->lockForUpdate()->firstOrFail();

            if (! $lockedWallet->status || bccomp($lockedWallet->balance, $amount, 2) < 0) {
                throw ValidationException::withMessages(['wallet' => ['Portefeuille inactif ou solde insuffisant.']]);
            }

            $before = $lockedWallet->balance;
            $after = bcsub($before, $amount, 2);
            $lockedWallet->update(['balance' => $after]);
            $transaction = WalletTransaction::create([
                'wallet_id' => $lockedWallet->id,
                'reference' => Str::upper($type->value).'-'.Str::uuid(),
                'type' => $type,
                'direction' => WalletTransactionDirectionEnum::DEBIT,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
            ]);
            $wallet->refresh();

            return $transaction;
        });
    }
}
