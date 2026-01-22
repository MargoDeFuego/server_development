<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'user']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin12345'),
                'role_id' => $adminRole->id,
            ]
        );

        // если пользователь уже был, обновим роль
        if ($admin->role_id !== $adminRole->id) {
            $admin->role_id = $adminRole->id;
            $admin->save();
        }
    }
}
