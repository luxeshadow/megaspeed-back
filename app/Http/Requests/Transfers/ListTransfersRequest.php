<?php

namespace App\Http\Requests\Transfers;

use App\Enums\Transfers\TransferFundingMethodEnum;
use App\Enums\Transfers\TransferStatusEnum;
use App\Models\Transfer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ListTransfersRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewAny', Transfer::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::enum(TransferStatusEnum::class)],
            'funding_method' => ['sometimes', Rule::enum(TransferFundingMethodEnum::class)],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
