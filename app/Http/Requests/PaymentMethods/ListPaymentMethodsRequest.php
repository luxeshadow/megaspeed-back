<?php

namespace App\Http\Requests\PaymentMethods;

use App\Models\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ListPaymentMethodsRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewAny', PaymentMethod::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
