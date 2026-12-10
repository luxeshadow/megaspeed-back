<?php

namespace App\Actions\Transfers;

use App\Actions\Notifications\CreateNotificationAction;
use App\Enums\Notifications\NotificationTypeEnum;
use App\Enums\Transfers\TransferStatusEnum;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ConfirmTransferAction
{
    public function __construct(private readonly CreateNotificationAction $createNotification) {}

    /**
     * Confirmation à appeler uniquement après authentification du webhook PayGate.
     */
    public function execute(array $confirmation): Transfer
    {
        $data = Validator::make($confirmation, [
            'reference' => ['required', 'string'],
            'payout_reference' => ['required', 'string'],
            'operator_reference' => ['required', 'string'],
            'status' => ['required', 'in:processed'],
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,16}(\.\d{1,2})?$/'],
            'phone_number' => ['required', 'string'],
            'network' => ['required', 'string'],
        ])->validate();

        return DB::transaction(function () use ($data): Transfer {
            $transfer = Transfer::where('transfer_reference', $data['reference'])->lockForUpdate()->firstOrFail();
            $account = $transfer->recipientAccount()->withTrashed()->with('recipient', 'operator')->firstOrFail();

            if ($transfer->execution_method !== 'paygate'
                || bccomp($transfer->receive_amount, (string) $data['amount'], 2) !== 0
                || $account->phone_number !== $data['phone_number']
                || ! $account->operator
                || strtoupper($account->operator->code) !== strtoupper($data['network'])) {
                throw ValidationException::withMessages(['confirmation' => ['La confirmation ne correspond pas au transfert.']]);
            }

            if ($transfer->status === TransferStatusEnum::COMPLETED) {
                if ($transfer->execution_method_reference !== $data['payout_reference']) {
                    throw ValidationException::withMessages(['confirmation' => ['La référence de décaissement ne correspond pas.']]);
                }

                return $transfer;
            }

            if ($transfer->status !== TransferStatusEnum::PROCESSING) {
                throw ValidationException::withMessages(['transfer' => ['Ce transfert n’est pas en cours de versement.']]);
            }

            $transfer->update([
                'status' => TransferStatusEnum::COMPLETED,
                'execution_method_reference' => $data['payout_reference'],
            ]);

            $this->createNotification->execute(
                $transfer->sender,
                'Transfert effectué',
                ($account->recipient?->fullname ?? 'Votre destinataire').' a reçu un transfert de '.$transfer->receive_amount.' '.$transfer->destination_currency.'.',
                NotificationTypeEnum::TRANSFER_COMPLETED,
                ['transfer_id' => $transfer->id, 'amount' => $transfer->receive_amount, 'currency' => $transfer->destination_currency, 'payout_reference' => $data['payout_reference'], 'operator_reference' => $data['operator_reference']],
            );

            return $transfer;
        });
    }
}
