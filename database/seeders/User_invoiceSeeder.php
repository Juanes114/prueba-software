<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class User_invoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_invoices')->insert([
            ['order_id' => 1, 'payment_id' => 1, 'date' => '2025-01-01', 'total' => 20000, 'issued_at' => '2025-01-01 10:00:00'],
            ['order_id' => 4, 'payment_id' => 2, 'date' => '2025-01-04', 'total' => 30000, 'issued_at' => '2025-01-04 11:30:00'],
            ['order_id' => 6, 'payment_id' => 3, 'date' => '2025-01-06', 'total' => 20000, 'issued_at' => '2025-01-06 14:45:00'],
            ['order_id' => 9, 'payment_id' => 4, 'date' => '2025-01-09', 'total' => 10000, 'issued_at' => '2025-01-09 17:20:00'],
            ['order_id' => 11, 'payment_id' => 5, 'date' => '2025-01-11', 'total' => 20000, 'issued_at' => '2025-01-11 18:10:00'],
            ['order_id' => 14, 'payment_id' => 6, 'date' => '2025-01-14', 'total' => 30000, 'issued_at' => '2025-01-14 22:30:00'],
            ['order_id' => 16, 'payment_id' => 7, 'date' => '2025-01-16', 'total' => 15000, 'issued_at' => '2025-01-16 17:45:00'],
            ['order_id' => 18, 'payment_id' => 8, 'date' => '2025-01-18', 'total' => 25000, 'issued_at' => '2025-01-18 18:20:00'],
            ['order_id' => 21, 'payment_id' => 9, 'date' => '2025-01-21', 'total' => 22000, 'issued_at' => '2025-01-21 19:05:00'],
            ['order_id' => 23, 'payment_id' => 10, 'date' => '2025-01-23', 'total' => 2000, 'issued_at' => '2025-01-23 20:10:00'],
            ['order_id' => 26, 'payment_id' => 11, 'date' => '2025-01-26', 'total' => 4000, 'issued_at' => '2025-01-26 21:15:00'],
            ['order_id' => 28, 'payment_id' => 12, 'date' => '2025-01-28', 'total' => 28000, 'issued_at' => '2025-01-28 22:30:00'],
            ['order_id' => 30, 'payment_id' => 13, 'date' => '2025-01-30', 'total' => 5000, 'issued_at' => '2025-01-30 23:45:00'],
        ]);
    }
}