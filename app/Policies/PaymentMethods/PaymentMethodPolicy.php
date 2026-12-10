<?php

namespace App\Policies\PaymentMethods;

use App\Enums\Users\UserRolesEnum;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PaymentMethodPolicy
{
    public function before(User $user, string $ability): ?Response
    {
        return $user->status === 'active' ? null : Response::deny('Votre compte n’est pas actif.');
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PaymentMethod $paymentMethod): bool
    {
        return true;
    }

    public function create(User $user): Response
    {
        return $user->hasRole(UserRolesEnum::ADMIN->value, 'web')
            ? Response::allow()
            : Response::deny('Seul un administrateur peut gérer les méthodes de paiement.');
    }

    public function update(User $user, PaymentMethod $paymentMethod): Response
    {
        return $this->create($user);
    }

    public function delete(User $user, PaymentMethod $paymentMethod): Response
    {
        return $this->create($user);
    }
}
