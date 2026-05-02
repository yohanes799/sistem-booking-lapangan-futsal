<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel bookings menyimpan data pemesanan lapangan
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');   // Relasi ke users
            $table->foreignId('field_id')->constrained()->onDelete('cascade');  // Relasi ke fields
            $table->string('booking_code')->unique();        // Kode booking unik
            $table->date('booking_date');                    // Tanggal booking
            $table->time('start_time');                      // Jam mulai
            $table->time('end_time');                        // Jam selesai
            $table->integer('duration');                     // Durasi dalam jam
            $table->decimal('total_price', 10, 2);          // Total harga
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->text('notes')->nullable();               // Catatan tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
