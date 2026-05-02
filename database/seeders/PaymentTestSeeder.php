<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Field;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentTestSeeder extends Seeder
{
    public function run(): void
    {
        $user  = User::where('role', 'user')->first();
        $field = Field::first();

        // Buat booking dummy
        $booking = Booking::create([
            'user_id'      => $user->id,
            'field_id'     => $field->id,
            'booking_code' => Booking::generateCode(),
            'booking_date' => now()->addDay()->format('Y-m-d'),
            'start_time'   => '10:00:00',
            'end_time'     => '12:00:00',
            'duration'     => 2,
            'total_price'  => $field->price_per_hour * 2,
            'status'       => 'confirmed',
        ]);

        // Buat payment pending untuk testing verifikasi
        Payment::create([
            'booking_id' => $booking->id,
            'amount'     => $booking->total_price,
            'method'     => 'transfer',
            'status'     => 'pending',
        ]);

        $this->command->info('Test payment created: Booking ' . $booking->booking_code);
    }
}
