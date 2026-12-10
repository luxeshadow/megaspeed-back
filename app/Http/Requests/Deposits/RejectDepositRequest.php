<?php

namespace App\Http\Requests\Deposits;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class RejectDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('reject', $this->route('deposit'));

        return true;
    }

    public function rules(): array
    {
        return [];
    }
}
