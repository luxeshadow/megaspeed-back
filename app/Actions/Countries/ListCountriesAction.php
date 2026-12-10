<?php

namespace App\Actions\Countries;

use App\Models\Country;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListCountriesAction
{
    public function execute(array $filters): LengthAwarePaginator
    {
        $query = Country::query();

        if (! empty($filters['search'])) {
            $query->where('name', 'like', '%'.$filters['search'].'%');
        }

        if (array_key_exists('status', $filters)) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('name')->orderBy('id')
            ->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
