<?php

namespace App\Actions\Transfers;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;

class GetCustomerTransfersAction
{
    public function execute(User $admin, string $credential, array $filters = []): LengthAwarePaginator
    {
        Gate::forUser($admin)->authorize('viewCustomer', Transfer::class);
        $credential = trim($credential);
        $field = filter_var($credential, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $customer = User::where($field, $credential)->firstOrFail();
        $query = Transfer::with('deposit.paymentMethod', 'recipientAccount.operator')
            ->where('sender_id', $customer->id);

        foreach (['status', 'funding_method'] as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        return $query->orderByDesc('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
