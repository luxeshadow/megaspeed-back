<?php

namespace App\Http\Requests\Operators;

use App\Models\Operator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ListOperatorsRequest extends FormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('viewAny', Operator::class);

        return true;
    }

    public function rules(): array
    {
        return [
            'country_id' => ['sometimes', 'integer', 'exists:countries,id'],
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
