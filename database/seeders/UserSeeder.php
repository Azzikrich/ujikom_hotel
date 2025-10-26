<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Hotel',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'role' => 'admin',
        ]);

        // Owner
        User::create([
            'name' => 'Owner Hotel',
            'email' => 'owner@hotel.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567891',
            'role' => 'owner',
        ]);

        // Resepsionis
        User::create([
            'name' => 'Resepsionis Hotel',
            'email' => 'resepsionis@hotel.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567892',
            'role' => 'resepsionis',
        ]);

        // Customer
        User::create([
            'name' => 'Customer Hotel',
            'email' => 'customer@hotel.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567893',
            'role' => 'customer',
        ]);
    }
}
