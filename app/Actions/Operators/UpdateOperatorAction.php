<?php

namespace App\Actions\Operators;

use App\Models\Operator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class UpdateOperatorAction
{
    public function execute(Operator $operator, array $data): Operator
    {
        $replaceLogo = array_key_exists('logo', $data);
        $path = null;

        if ($replaceLogo) {
            $path = $data['logo']?->store('operators/logos', 'public');

            if ($path === false) {
                throw new RuntimeException('Impossible d’enregistrer le logo.');
            }

            $data['logo'] = $path;
        }

        $oldLogo = null;

        try {
            $operator = DB::transaction(function () use ($operator, $data, &$oldLogo): Operator {
                $operator = Operator::whereKey($operator->id)->lockForUpdate()->firstOrFail();
                $oldLogo = $operator->logo;
                $operator->update($data);

                return $operator->refresh()->load('country');
            });
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        if ($replaceLogo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return $operator;
    }
}
