<?php

namespace App\Http\Resources\Deposits;

use App\Http\Resources\PaymentMethods\PaymentMethodResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepositResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'payment_method_id' => $this->payment_method_id,
            'payment_method' => new PaymentMethodResource($this->whenLoaded('paymentMethod')),
            'deposit_reference' => $this->deposit_reference,
            'payment_method_reference' => $this->payment_method_reference,
            'purpose' => $this->purpose->value,
            'amount' => $this->amount,
            'metadata' => $this->metadata,
            'status' => $this->status->value,
            'completed_at' => $this->completed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
