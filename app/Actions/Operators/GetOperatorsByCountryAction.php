<?php

namespace App\Actions\Operators;

use App\Models\Country;
use App\Models\Operator;
use Illuminate\Database\Eloquent\Collection;

class GetOperatorsByCountryAction
{
    /**
     * @return Collection<int, Operator>
     */
    public function execute(Country $country): Collection
    {
        return Operator::where('country_id', $country->id)
            ->orderBy('name')
            ->orderBy('id')
            ->get();
    }
}
