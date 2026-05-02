<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'field_id',
        'booking_id',
        'rating',
        'comment',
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

    // Relasi ke booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
