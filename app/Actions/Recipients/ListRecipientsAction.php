<?php

namespace App\Actions\Recipients;

use App\Enums\Users\UserRolesEnum;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListRecipientsAction
{
    public function execute(User $user, array $filters): LengthAwarePaginator
    {
        $query = Recipient::query();

        if (! $user->hasRole(UserRolesEnum::ADMIN->value, 'web')) {
            $query->where('owner_id', $user->id);
        }

        if (isset($filters['is_favorite'])) {
            $query->where('is_favorite', $filters['is_favorite']);
        }

        return $query->orderByDesc('id')->paginate($filters['per_page'] ?? 15)->withQueryString();
    }
}
