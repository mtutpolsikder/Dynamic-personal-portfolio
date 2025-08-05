<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'mtutpol@gmail.com'],
            [
                'name' => 'Utpol Sikder',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );
    }
}