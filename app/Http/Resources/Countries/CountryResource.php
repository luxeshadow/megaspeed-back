<?php

namespace App\Http\Resources\Countries;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'currency' => $this->currency,
            'phone_code' => $this->phone_code,
            'flag' => $this->flag,
            'flag_url' => $this->flag ? Storage::disk('public')->url($this->flag) : null,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
