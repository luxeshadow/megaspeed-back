<?php

namespace App\Actions\Transfers;

use App\Enums\Transfers\TransferStatusEnum;
use App\Models\Transfer;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CompleteTransferAction
{
    /**
     * @param  Closure(Transfer): void  $send  Versement fourni par l'intégration du prestataire.
     */
    public function execute(User $admin, Transfer $transfer, string $provider, Closure $send): Transfer
    {
        Gate::forUser($admin)->authorize('complete', $transfer);

        $transfer = DB::transaction(function () use ($transfer, $provider): Transfer {
            $transfer = Transfer::whereKey($transfer->id)->lockForUpdate()->firstOrFail();

            if ($transfer->status !== TransferStatusEnum::READY_TO_SEND) {
                throw ValidationException::withMessages(['transfer' => ['Seul un transfert prêt à être envoyé peut être lancé.']]);
            }

            $transfer->update(['execution_method' => $provider, 'status' => TransferStatusEnum::PROCESSING]);

            return $transfer;
        });

        // Un échec réseau laisse le transfert en cours : vérifier le résultat avant de réessayer.
        $send($transfer);

        return $transfer->refresh();
    }
}
