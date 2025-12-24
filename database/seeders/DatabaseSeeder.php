<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create single admin account
        User::updateOrCreate(
            ['email' => 'admin@huntrix.com'],
            [
                'name' => 'Admin Huntrix',
                'email' => 'admin@huntrix.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Create standard user account for testing
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Test User',
                'email' => 'user@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // $this->call(ProductSeeder::class); // Disabled as per user request to remove products
    }
}
