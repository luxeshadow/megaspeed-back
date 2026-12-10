<?php

namespace App\Actions\Operators;

use App\Models\Operator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class CreateOperatorAction
{
    public function execute(array $data): Operator
    {
        $logo = $data['logo'] ?? null;
        unset($data['logo']);
        $path = $logo?->store('operators/logos', 'public');

        if ($path === false) {
            throw new RuntimeException('Impossible d’enregistrer le logo.');
        }

        $data['logo'] = $path;

        try {
            return DB::transaction(fn (): Operator => Operator::create($data)->refresh()->load('country'));
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }
    }
}
