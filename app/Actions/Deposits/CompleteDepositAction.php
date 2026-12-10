<?php

namespace App\Actions\Deposits;

use App\Actions\Wallets\CreditWalletAction;
use App\Enums\Deposits\DepositPurposeEnum;
use App\Enums\Deposits\DepositStatusEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use App\Models\Deposit;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CompleteDepositAction
{
    public function __construct(private readonly CreditWalletAction $creditWallet) {}

    public function execute(User $admin, Deposit $deposit, string $paymentReference): Deposit
    {
        Gate::forUser($admin)->authorize('complete', $deposit);

        try {
            return DB::transaction(function () use ($admin, $deposit, $paymentReference): Deposit {
                $deposit = Deposit::whereKey($deposit->id)->lockForUpdate()->firstOrFail();

                if ($deposit->purpose !== DepositPurposeEnum::WALLET) {
                    throw ValidationException::withMessages([
                        'deposit' => ['Seul un dépôt destiné au portefeuille peut être confirmé ici.'],
                    ]);
                }

                if ($deposit->status === DepositStatusEnum::COMPLETED) {
                    return $deposit->load('paymentMethod');
                }

                if ($deposit->status !== DepositStatusEnum::PENDING) {
                    throw ValidationException::withMessages([
                        'deposit' => ['Seul un dépôt en attente peut être confirmé.'],
                    ]);
                }

                $wallet = Wallet::where('user_id', $deposit->user_id)
                    ->where('currency', 'CAD')
                    ->where('status', true)
                    ->firstOrFail();

                $transaction = $this->creditWallet->execute(
                    $wallet,
                    $deposit->amount,
                    WalletTransactionTypeEnum::DEPOSIT,
                );

                $metadata = $deposit->metadata ?? [];
                $metadata['wallet_transaction_id'] = $transaction->id;
                $metadata['confirmed_by'] = $admin->id;

                $deposit->update([
                    'payment_method_reference' => $paymentReference,
                    'status' => DepositStatusEnum::COMPLETED,
                    'completed_at' => now(),
                    'metadata' => $metadata,
                ]);

                return $deposit->load('paymentMethod');
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'payment_method_reference' => ['Cette référence de paiement a déjà été utilisée.'],
            ]);
        }
    }
}
