<?php

namespace App\Actions\Referrals;

use App\Actions\Notifications\CreateNotificationAction;
use App\Actions\Wallets\CreditWalletAction;
use App\Enums\Notifications\NotificationTypeEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use App\Models\Referral;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class RewardReferralAction
{
    public function __construct(
        private readonly CreditWalletAction $creditWallet,
        private readonly CreateNotificationAction $createNotification,
    ) {}

    public function execute(User $admin, Referral $referral): Referral
    {
        Gate::forUser($admin)->authorize('reward', $referral);

        return DB::transaction(function () use ($admin, $referral): Referral {
            $referral = Referral::whereKey($referral->id)->lockForUpdate()->firstOrFail();

            if ($referral->status === 'rewarded') {
                return $referral;
            }

            if ($referral->status !== 'pending') {
                throw ValidationException::withMessages([
                    'referral' => ['Ce parrainage ne peut pas être récompensé.'],
                ]);
            }

            $wallet = Wallet::where('user_id', $referral->referrer_id)
                ->where('currency', $referral->reward_currency)
                ->where('status', true)
                ->firstOrFail();

            $transaction = $this->creditWallet->execute(
                $wallet,
                $referral->reward_amount,
                WalletTransactionTypeEnum::REFERRAL,
            );

            $referral->update([
                'status' => 'rewarded',
                'rewarded_by' => $admin->id,
                'wallet_transaction_id' => $transaction->id,
                'rewarded_at' => now(),
            ]);

            $this->createNotification->execute(
                $referral->referrer,
                'Récompense de parrainage',
                'Vous avez été récompensé par Megaspeed. '.$referral->reward_amount.' '.$referral->reward_currency.' ont été crédités dans votre portefeuille.',
                NotificationTypeEnum::REFERRAL_REWARD,
                [
                    'referral_id' => $referral->id,
                    'wallet_transaction_id' => $transaction->id,
                    'amount' => $referral->reward_amount,
                    'currency' => $referral->reward_currency,
                ],
            );

            return $referral;
        });
    }
}
