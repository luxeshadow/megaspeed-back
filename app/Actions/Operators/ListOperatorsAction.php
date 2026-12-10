<?php

namespace App\Actions\Operators;

use App\Models\Operator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListOperatorsAction
{
    public function execute(array $filters): LengthAwarePaginator
    {
        $query = Operator::with('country');

        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        if (isset($filters['country_id'])) {
            $query->where('country_id', $filters['country_id']);
        }

        if (array_key_exists('status', $filters)) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('name')->orderBy('id')
            ->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
