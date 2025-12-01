<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Buat akun demo user biasa
        User::updateOrCreate([
            'email' => 'user@example.com',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('user123'),
            'role' => 'user',
        ]);

        // Buat akun demo mitra
        User::updateOrCreate([
            'email' => 'mitra@sinikos.com',
        ], [
            'name' => 'Mitra Demo',
            'password' => bcrypt('mitra123'),
            'role' => 'mitra',
            'phone' => '081234567890',
        ]);
    }
    
}
