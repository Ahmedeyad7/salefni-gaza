<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@salefni.com'],
            [
                'name' => 'مدير النظام',
                'phone' => '0599000000',
                'password' => Hash::make('admin123456'),
                'is_admin' => true,
                'location_area' => 'غزة',
                'points_balance' => 0,
                'is_active' => true,
            ]
        );
    }
}