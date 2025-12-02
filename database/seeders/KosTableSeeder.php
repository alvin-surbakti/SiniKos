<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class KosTableSeeder extends Seeder
{
    public function run(): void
    {
        // Get the mitra user ID
        $mitraUser = User::where('email', 'mitra@sinikos.com')->first();
        $mitraUserId = $mitraUser ? $mitraUser->id : 1; // fallback to 1 if not found

        $kosData = [
            [
                'name' => 'Kos Putra Fahri',
                'location' => 'Jl. Jend Sudirman No 10, Kulon Progo',
                'price' => 600000,
                'image_url' => 'images/kos_putra.jpg',
                'status' => 'tersedia',
                'has_wifi' => true,
                'has_laundry' => false,
                'total_bedrooms' => 5,
                'total_bathrooms' => 2,
                'user_id' => $mitraUserId,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Kos Pak Herman',
                'location' => 'Jl. Mawar Indah, Kebumen',
                'price' => 350000,
                'image_url' => 'images/kos_putri.jpg',
                'status' => 'tersedia',
                'has_wifi' => false,
                'has_laundry' => true,
                'total_bedrooms' => 4,
                'total_bathrooms' => 1,
                'user_id' => $mitraUserId,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Kos Mba Ayu',
                'location' => 'Jl. Melati No 20, Bondowoso',
                'price' => 500000,
                'image_url' => 'images/kos_utama.jpg',
                'status' => 'tersedia',
                'has_wifi' => true,
                'has_laundry' => false,
                'total_bedrooms' => 3,
                'total_bathrooms' => 2,
                'user_id' => $mitraUserId,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'name' => 'Kos Seruni',
                'location' => 'Jl. Wartakusuma Gang Perkebunan',
                'price' => 500000,
                'image_url' => 'images/kos_putri.jpg',
                'status' => 'tersedia',
                'has_wifi' => true,
                'has_laundry' => true,
                'total_bedrooms' => 4,
                'total_bathrooms' => 2,
                'user_id' => $mitraUserId,
                'created_at' => now(), 'updated_at' => now()
            ],
        ];

        DB::table('kos')->insert($kosData);
    }
}
