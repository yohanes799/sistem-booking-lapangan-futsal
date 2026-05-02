<?php

namespace Database\Seeders;

use App\Models\Field;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            [
                'name'          => 'Lapangan A - Indoor',
                'type'          => 'futsal',
                'description'   => 'Lapangan futsal indoor dengan lantai vinyl berkualitas tinggi. Dilengkapi AC, pencahayaan LED, dan tribun penonton. Cocok untuk turnamen dan latihan rutin.',
                'price_per_hour'=> 150000,
                'status'        => 'available',
                'open_time'     => '08:00:00',
                'close_time'    => '22:00:00',
                'capacity'      => 10,
            ],
            [
                'name'          => 'Lapangan B - Indoor',
                'type'          => 'futsal',
                'description'   => 'Lapangan futsal indoor standar FIFA dengan rumput sintetis premium. Tersedia loker dan kamar mandi bersih.',
                'price_per_hour'=> 120000,
                'status'        => 'available',
                'open_time'     => '08:00:00',
                'close_time'    => '22:00:00',
                'capacity'      => 10,
            ],
            [
                'name'          => 'Lapangan C - Outdoor',
                'type'          => 'futsal',
                'description'   => 'Lapangan futsal outdoor dengan atap kanopi. Rumput sintetis tahan cuaca, cocok untuk bermain sore hari.',
                'price_per_hour'=> 80000,
                'status'        => 'available',
                'open_time'     => '07:00:00',
                'close_time'    => '21:00:00',
                'capacity'      => 10,
            ],
            [
                'name'          => 'Lapangan D - VIP',
                'type'          => 'futsal',
                'description'   => 'Lapangan VIP dengan fasilitas premium: ruang ganti eksklusif, minuman gratis, dan fotografer tersedia. Ideal untuk acara khusus.',
                'price_per_hour'=> 250000,
                'status'        => 'available',
                'open_time'     => '09:00:00',
                'close_time'    => '22:00:00',
                'capacity'      => 12,
            ],
            [
                'name'          => 'Lapangan E - Mini',
                'type'          => 'futsal',
                'description'   => 'Lapangan mini futsal untuk 3v3 atau 4v4. Cocok untuk latihan teknik dan permainan santai bersama teman.',
                'price_per_hour'=> 60000,
                'status'        => 'available',
                'open_time'     => '08:00:00',
                'close_time'    => '21:00:00',
                'capacity'      => 8,
            ],
        ];

        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}
