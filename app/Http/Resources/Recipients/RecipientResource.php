<?php

namespace App\Http\Resources\Recipients;

use App\Http\Resources\RecipientAccounts\RecipientAccountResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'owner_id' => $this->owner_id,
            'fullname' => $this->fullname,
            'is_favorite' => $this->is_favorite,
            'accounts' => RecipientAccountResource::collection($this->whenLoaded('accounts')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
