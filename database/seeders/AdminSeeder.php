<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bookingland.com'],
            [
                'name'        => 'Admin',
                'password'    => Hash::make('password123'),
                'role'        => 'admin',
                'is_active'   => true,
                'is_verified' => true,
            ]
        );
    }
}