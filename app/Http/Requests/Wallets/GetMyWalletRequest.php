<?php

namespace App\Http\Requests\Wallets;

use App\Models\Wallet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class GetMyWalletRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewMy', Wallet::class);

        return true;
    }

    public function rules(): array
    {
        return [];
    }
}
