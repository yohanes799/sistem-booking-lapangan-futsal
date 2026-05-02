<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel fields menyimpan data lapangan futsal
     */
    public function up(): void
    {
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // Nama lapangan
            $table->string('type')->default('futsal');       // Jenis lapangan
            $table->text('description')->nullable();         // Deskripsi lapangan
            $table->decimal('price_per_hour', 10, 2);       // Harga per jam
            $table->string('image')->nullable();             // Foto lapangan
            $table->enum('status', ['available', 'maintenance', 'closed'])->default('available');
            $table->time('open_time')->default('08:00:00');  // Jam buka
            $table->time('close_time')->default('22:00:00'); // Jam tutup
            $table->integer('capacity')->default(10);        // Kapasitas pemain
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
