<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Mặc định mọi user seed đều có role 'user'
        User::factory()
            ->count(50)
            ->state(fn() => ['role' => 'user'])
            ->create();
    }
}