<?php

namespace App\Actions\Transfers;

use App\Enums\Users\UserRolesEnum;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListTransfersAction
{
    public function execute(User $user, array $filters, bool $onlyMine = false): LengthAwarePaginator
    {
        $query = Transfer::with('deposit.paymentMethod', 'recipientAccount.operator');
        if ($onlyMine || ! $user->hasRole(UserRolesEnum::ADMIN->value, 'web')) {
            $query->where('sender_id', $user->id);
        }
        foreach (['status', 'funding_method'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        return $query->orderByDesc('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
