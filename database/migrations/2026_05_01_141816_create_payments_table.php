<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel payments menyimpan data pembayaran
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade'); // Relasi ke bookings
            $table->decimal('amount', 10, 2);                // Jumlah pembayaran
            $table->enum('method', ['transfer', 'cash', 'ewallet'])->default('transfer');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('proof_image')->nullable();       // Bukti pembayaran
            $table->text('notes')->nullable();               // Catatan admin
            $table->timestamp('verified_at')->nullable();    // Waktu verifikasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
