<?php

 // database/migrations/*_create_kos_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            
            // Data Utama
            $table->string('name');
            $table->string('location');
            $table->decimal('price', 10, 0); // Menyimpan harga (contoh: 500000)
            $table->string('image_url'); // Path atau URL gambar kos
            $table->enum('status', ['tersedia', 'penuh'])->default('tersedia'); // Status 'Penuh' atau 'Tersedia'
            
            // Fasilitas (Amenities)
            $table->boolean('has_wifi')->default(false);
            $table->boolean('has_laundry')->default(false);
            $table->integer('total_bedrooms'); // Jumlah Kamar Tidur
            $table->integer('total_bathrooms'); // Jumlah Kamar Mandi
            
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relasi ke users (mitra)
            $table->timestamps(); // kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
