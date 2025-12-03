<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        // Tiket Kebun Raya Bogor
        Ticket::create([
            'name' => 'Tiket Reguler Weekday',
            'location' => 'Bogor',
            'type' => 'regular',
            'price' => 25000,
            'description' => 'Tiket masuk reguler hari Senin-Jumat',
            'quota' => 5000,
            'is_active' => true
        ]);

        Ticket::create([
            'name' => 'Tiket Weekend/Holiday',
            'location' => 'Bogor',
            'type' => 'weekend',
            'price' => 35000,
            'description' => 'Tiket masuk hari Sabtu, Minggu & libur nasional',
            'quota' => 7000,
            'is_active' => true
        ]);

        Ticket::create([
            'name' => 'Tiket Pelajar/Mahasiswa',
            'location' => 'Bogor',
            'type' => 'student',
            'price' => 15000,
            'description' => 'Dengan menunjukkan kartu pelajar/mahasiswa yang berlaku',
            'quota' => 1000,
            'is_active' => true
        ]);

        // Tiket Kebun Raya Cibodas
        Ticket::create([
            'name' => 'Tiket Reguler Cibodas',
            'location' => 'Cibodas',
            'type' => 'regular',
            'price' => 18000,
            'description' => 'Tiket masuk reguler Kebun Raya Cibodas',
            'quota' => 3000,
            'is_active' => true
        ]);

        // Tiket Kebun Raya Bali
        Ticket::create([
            'name' => 'Tiket Reguler Bali',
            'location' => 'Bali',
            'type' => 'regular',
            'price' => 20000,
            'description' => 'Tiket masuk Kebun Raya Bali',
            'quota' => 4000,
            'is_active' => true
        ]);

        // Tiket lainnya menggunakan factory
        Ticket::factory()->count(10)->create();
    }
}
