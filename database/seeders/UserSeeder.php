<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_SEED_EMAIL');
        $password = env('ADMIN_SEED_PASSWORD');

        // Never truncate production users or create a predictable default password.
        if (! is_string($email) || trim($email) === '' || ! is_string($password) || $password === '') {
            return;
        }

        User::firstOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'name' => env('ADMIN_SEED_NAME', 'Store Admin'),
                'password' => $password,
            ],
        );
    }
}
