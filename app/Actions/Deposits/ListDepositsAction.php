<?php

namespace App\Actions\Deposits;

use App\Enums\Users\UserRolesEnum;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListDepositsAction
{
    public function execute(User $user, array $filters): LengthAwarePaginator
    {
        $query = Deposit::with('paymentMethod');

        if (! $user->hasRole(UserRolesEnum::ADMIN->value, 'web')) {
            $query->where('user_id', $user->id);
        }

        foreach (['status', 'purpose', 'payment_method_id'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        return $query->orderByDesc('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
