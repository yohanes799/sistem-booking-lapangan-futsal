<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'field_id',
        'booking_code',
        'booking_date',
        'start_time',
        'end_time',
        'duration',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'total_price'  => 'decimal:2',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke lapangan
    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    // Relasi ke pembayaran (satu booking punya satu payment)
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Relasi ke review
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    // Generate kode booking unik
    public static function generateCode(): string
    {
        do {
            $code = 'FTB-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    // Accessor: label status dengan warna
    // Jika cancelled dan ada payment rejected → tampilkan "Ditolak Admin"
    public function getStatusBadgeAttribute(): array
    {
        if ($this->status === 'cancelled') {
            // Cek apakah pembatalan karena payment ditolak admin
            $hasRejectedPayment = $this->payment && $this->payment->status === 'rejected';
            if ($hasRejectedPayment) {
                return ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800'];
            }
            return ['label' => 'Dibatalkan', 'class' => 'bg-red-100 text-red-800'];
        }

        return match ($this->status) {
            'pending'   => ['label' => 'Menunggu', 'class' => 'bg-yellow-100 text-yellow-800'],
            'confirmed' => ['label' => 'Dikonfirmasi', 'class' => 'bg-blue-100 text-blue-800'],
            'completed' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-800'],
            default     => ['label' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'],
        };
    }
}
