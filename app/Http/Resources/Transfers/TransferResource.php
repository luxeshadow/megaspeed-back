<?php

namespace App\Http\Resources\Transfers;

use App\Http\Resources\Deposits\DepositResource;
use App\Http\Resources\RecipientAccounts\RecipientAccountResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sender_id' => $this->sender_id,
            'recipient_account_id' => $this->recipient_account_id,
            'deposit_id' => $this->deposit_id,
            'transfer_reference' => $this->transfer_reference,
            'funding_method' => $this->funding_method->value,
            'send_amount' => $this->send_amount,
            'source_currency' => $this->source_currency,
            'execution_method' => $this->execution_method,
            'execution_method_reference' => $this->execution_method_reference,
            'receive_amount' => $this->receive_amount,
            'transfer_rate' => $this->transfer_rate,
            'destination_currency' => $this->destination_currency,
            'status' => $this->status->value,
            'status_updated_at' => $this->status_updated_at?->toISOString(),
            'deposit' => new DepositResource($this->whenLoaded('deposit')),
            'recipient_account' => new RecipientAccountResource($this->whenLoaded('recipientAccount')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
