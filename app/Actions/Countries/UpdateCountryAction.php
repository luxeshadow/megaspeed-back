<?php

namespace App\Actions\Countries;

use App\Models\Country;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class UpdateCountryAction
{
    public function execute(Country $country, array $data): Country
    {
        $replaceFlag = array_key_exists('flag', $data);
        $path = null;

        if ($replaceFlag) {
            $path = $data['flag']?->store('countries/flags', 'public');

            if ($path === false) {
                throw new RuntimeException('Impossible d’enregistrer le drapeau.');
            }

            $data['flag'] = $path;
        }

        $oldFlag = null;

        try {
            $country = DB::transaction(function () use ($country, $data, &$oldFlag): Country {
                $country = Country::whereKey($country->id)->lockForUpdate()->firstOrFail();
                $oldFlag = $country->flag;
                $country->update($data);

                return $country->refresh();
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        if ($replaceFlag && $oldFlag) {
            Storage::disk('public')->delete($oldFlag);
        }

        return $country;
    }
}
