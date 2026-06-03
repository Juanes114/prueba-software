<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Provider_invoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('provider_invoices')->insert([
            ['provider_id' => 1, 'total' => 250000, 'issued_at' => '2025-02-01 10:00:00'],
            ['provider_id' => 2, 'total' => 180000, 'issued_at' => '2025-02-02 11:30:00'],
            ['provider_id' => 3, 'total' => 300000, 'issued_at' => '2025-02-03 12:45:00'],
            ['provider_id' => 4, 'total' => 220000, 'issued_at' => '2025-02-04 14:20:00'],
            ['provider_id' => 5, 'total' => 270000, 'issued_at' => '2025-02-05 15:10:00'],
            ['provider_id' => 6, 'total' => 320000, 'issued_at' => '2025-02-06 16:30:00'],
            ['provider_id' => 7, 'total' => 150000, 'issued_at' => '2025-02-07 17:45:00'],
            ['provider_id' => 8, 'total' => 200000, 'issued_at' => '2025-02-08 18:20:00'],
            ['provider_id' => 9, 'total' => 240000, 'issued_at' => '2025-02-09 19:05:00'],
            ['provider_id' => 10, 'total' => 190000, 'issued_at' => '2025-02-10 20:10:00'],
            ['provider_id' => 11, 'total' => 210000, 'issued_at' => '2025-02-11 21:15:00'],
            ['provider_id' => 12, 'total' => 260000, 'issued_at' => '2025-02-12 22:30:00'],
            ['provider_id' => 13, 'total' => 280000, 'issued_at' => '2025-02-13 23:45:00'],
            ['provider_id' => 14, 'total' => 310000, 'issued_at' => '2025-02-14 08:10:00'],
            ['provider_id' => 15, 'total' => 290000, 'issued_at' => '2025-02-15 09:25:00'],
        ]);
    }
}
