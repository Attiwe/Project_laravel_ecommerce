<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make(env('ADMIN_DEFAULT_PASSWORD', '123456789')),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]
        );

        if (! $admin->is_admin) {
            $admin->update(['is_admin' => true]);
        }
    }
}
