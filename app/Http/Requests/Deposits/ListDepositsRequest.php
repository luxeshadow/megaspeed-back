<?php

namespace App\Http\Requests\Deposits;

use App\Enums\Deposits\DepositPurposeEnum;
use App\Enums\Deposits\DepositStatusEnum;
use App\Models\Deposit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ListDepositsRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewAny', Deposit::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::enum(DepositStatusEnum::class)],
            'purpose' => ['sometimes', Rule::enum(DepositPurposeEnum::class)],
            'payment_method_id' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
