<?php

namespace App\Actions\Countries;

use App\Models\Country;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteCountryAction
{
    public function execute(Country $country): void
    {
        DB::transaction(function () use ($country): void {
            $country = Country::whereKey($country->id)->lockForUpdate()->firstOrFail();

            if ($country->operators()->exists()) {
                throw ValidationException::withMessages([
                    'country' => ['Ce pays est lié à un opérateur. Désactivez-le au lieu de le supprimer.'],
                ]);
            }

            $country->delete();

        });

    }
}
