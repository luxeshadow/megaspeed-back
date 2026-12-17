<?php

namespace App\Actions\Auth;

use App\Actions\Referrals\CreateReferralAction;
use App\Actions\Wallets\CreateWalletAction;
use App\Actions\Wallets\CreditWalletAction;
use App\Enums\Users\UserRolesEnum;
use App\Enums\WalletTransactions\WalletTransactionTypeEnum;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class RegisterUserAction
{
    public function __construct(
        private CreateWalletAction $createWallet,
        private CreditWalletAction $creditWallet,
        private CreateReferralAction $createReferral,
    ) {}

    public function execute(array $data): array
    {
        Validator::make($data, ['has_accepted_policy' => ['required', 'boolean', 'accepted']], [
            'has_accepted_policy.required' => 'Vous devez accepter la politique de confidentialité.',
            'has_accepted_policy.accepted' => 'Vous devez accepter la politique de confidentialité.',
        ])->validate();

        return DB::transaction(function () use ($data): array {
            $user = User::create([
                'fullname' => $data['fullname'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'status' => 'active',
                'has_accepted_policy' => true,
                'google_id' => $data['google_id'] ?? null,
            ]);

            $user->assignRole(Role::findOrCreate(UserRolesEnum::CUSTOMER->value, 'web'));

            $wallet = $this->createWallet->execute($user);
            $this->creditWallet->execute($wallet, '5.00', WalletTransactionTypeEnum::BONUS);

            if (! empty($data['referral_code'])) {
                $this->createReferral->execute($user, $data['referral_code']);
            }

            return [
                'user' => $user,
                'wallet' => $wallet,
                'token' => $user->createToken('auth_token')->plainTextToken,
            ];
        });
    }
}
