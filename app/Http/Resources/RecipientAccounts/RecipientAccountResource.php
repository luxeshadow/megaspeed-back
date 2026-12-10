<?php

namespace App\Http\Resources\RecipientAccounts;

use App\Http\Resources\Operators\OperatorResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipientAccountResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'recipient_id' => $this->recipient_id,
            'operator_id' => $this->operator_id,
            'operator' => new OperatorResource($this->whenLoaded('operator')),
            'phone_number' => $this->phone_number,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
