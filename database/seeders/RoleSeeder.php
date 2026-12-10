<?php

namespace Database\Seeders;

use App\Enums\Users\UserRolesEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (UserRolesEnum::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }
    }
}
