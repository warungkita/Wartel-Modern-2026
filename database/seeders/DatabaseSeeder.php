<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@wartel.com'],
            [
                'name' => 'Admin Wartel',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Create kasir user
        User::firstOrCreate(
            ['email' => 'kasir@wartel.com'],
            [
                'name' => 'Kasir Wartel',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );

        // Create 4 default tablets
        \App\Models\Device::firstOrCreate(['name' => 'Tablet 1'], [
            'device_token' => \Illuminate\Support\Str::random(64),
            'status' => 'offline',
        ]);
        \App\Models\Device::firstOrCreate(['name' => 'Tablet 2'], [
            'device_token' => \Illuminate\Support\Str::random(64),
            'status' => 'offline',
        ]);
        \App\Models\Device::firstOrCreate(['name' => 'Tablet 3'], [
            'device_token' => \Illuminate\Support\Str::random(64),
            'status' => 'offline',
        ]);
        \App\Models\Device::firstOrCreate(['name' => 'Tablet 4'], [
            'device_token' => \Illuminate\Support\Str::random(64),
            'status' => 'offline',
        ]);
    }
}
