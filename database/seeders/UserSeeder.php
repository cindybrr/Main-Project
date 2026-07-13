<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@assetreq.test',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_ADMIN,
            ],
            [
                'name'     => 'Staff Pengguna',
                'email'    => 'staff@assetreq.test',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_STAFF,
            ],
            [
                'name'     => 'Finance Officer',
                'email'    => 'finance@assetreq.test',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_FINANCE,
            ],
            [
                'name'     => 'Manager',
                'email'    => 'manager@assetreq.test',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_MANAGER,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
