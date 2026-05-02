<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'price_per_hour',
        'image',
        'status',
        'open_time',
        'close_time',
        'capacity',
    ];

    // Relasi: satu lapangan bisa punya banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi: satu lapangan bisa punya banyak review
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Accessor: hitung rata-rata rating
    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    // Cek apakah lapangan tersedia pada waktu tertentu
    public function isAvailable(string $date, string $startTime, string $endTime): bool
    {
        return !$this->bookings()
            ->where('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();
    }
}
