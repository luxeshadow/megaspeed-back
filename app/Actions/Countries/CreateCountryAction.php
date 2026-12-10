<?php

namespace App\Actions\Countries;

use App\Models\Country;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class CreateCountryAction
{
    public function execute(array $data): Country
    {
        $flag = $data['flag'] ?? null;
        unset($data['flag']);
        $path = $flag?->store('countries/flags', 'public');

        if ($path === false) {
            throw new RuntimeException('Impossible d’enregistrer le drapeau.');
        }

        $data['flag'] = $path;

        try {
            return DB::transaction(fn (): Country => Country::create($data)->refresh());
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }
    }
}
