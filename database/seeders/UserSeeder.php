<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed akun awal Admin dan Kasir secara idempoten.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin LaundryPro',
                'email' => 'admin@laundrypro.test',
                'password' => Hash::make('admin12345'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Kasir LaundryPro',
                'email' => 'kasir@laundrypro.test',
                'password' => Hash::make('kasir12345'),
                'role' => User::ROLE_KASIR,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
