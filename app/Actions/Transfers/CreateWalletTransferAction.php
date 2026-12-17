<?php

namespace App\Actions\Transfers;

use App\Actions\Wallets\DebitWalletAction;
use App\Enums\Transfers\TransferAmountLimitEnum;
use App\Enums\Transfers\TransferFundingMethodEnum;
use App\Enums\Transfers\TransferStatusEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use App\Models\ExchangeRate;
use App\Models\RecipientAccount;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateWalletTransferAction
{
    public function __construct(private readonly DebitWalletAction $debitWallet) {}

    public function execute(User $user, array $data): Transfer
    {
        return DB::transaction(function () use ($user, $data): Transfer {
            $account = RecipientAccount::with('recipient', 'operator.country')
                ->findOrFail($data['recipient_account_id']);

            Gate::forUser($user)->authorize('transfer', $account);

            $amount = (string) $data['send_amount'];

            if (! preg_match('/^\d{1,16}(\.\d{1,2})?$/', $amount) || bccomp($amount, '0', 2) <= 0) {
                throw ValidationException::withMessages([
                    'send_amount' => ['Le montant doit être positif avec au maximum deux décimales.'],
                ]);
            }

            if (bccomp($amount, TransferAmountLimitEnum::MAX_AMOUNT->value, 2) > 0) {
                throw ValidationException::withMessages([
                    'send_amount' => ['Le montant maximum par transfert est de '.TransferAmountLimitEnum::MAX_AMOUNT->value.' CAD.'],
                ]);
            }

            $currency = $account->operator?->country?->currency;
            $rate = ExchangeRate::where('source_currency', 'CAD')
                ->where('destination_currency', $currency)
                ->orderByDesc('id')
                ->first();

            if (! $currency || ! $rate || bccomp($rate->rate, '0', 6) <= 0) {
                throw ValidationException::withMessages([
                    'recipient_account_id' => ['Aucun taux de change disponible pour ce compte destinataire.'],
                ]);
            }

            $receiveAmount = bcadd(bcmul($amount, $rate->rate, 8), '0.005', 2);

            if (bccomp($receiveAmount, '0', 2) <= 0 || bccomp($receiveAmount, '9999999999999999.99', 2) > 0) {
                throw ValidationException::withMessages([
                    'send_amount' => ['Le montant reçu est hors des limites acceptées.'],
                ]);
            }

            $wallet = Wallet::where('user_id', $user->id)
                ->where('currency', 'CAD')->where('status', true)->firstOrFail();

            $this->debitWallet->execute($wallet, $amount, WalletTransactionTypeEnum::TRANSFER);

            $transfer = Transfer::create([
                'sender_id' => $user->id,
                'recipient_account_id' => $account->id,
                'deposit_id' => null,
                'transfer_reference' => 'TRF-'.Str::uuid(),
                'funding_method' => TransferFundingMethodEnum::WALLET,
                'send_amount' => $amount,
                'source_currency' => 'CAD',
                'receive_amount' => $receiveAmount,
                'transfer_rate' => $rate->rate,
                'destination_currency' => $currency,
                'status' => TransferStatusEnum::READY_TO_SEND,
            ]);

            return $transfer->load('recipientAccount.operator');
        });
    }
}
