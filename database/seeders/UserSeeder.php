<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Owner',
            'email' => 'owner@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        User::create([
        'name' => 'Kasir',
        'email' => 'kasir@gmail.com',
        'email_verified_at' => now(),
        'password' => 'password',
        'role' => 'kasir',
    ]);
    }
}
