<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('payments')->insert([
            ['order_id' => 1, 'date' => '2025-01-01 10:00:00', 'payment_method' => 'Tarjeta de crédito', 'amount' => 20000],
            ['order_id' => 4, 'date' => '2025-01-04 11:30:00', 'payment_method' => 'Efectivo', 'amount' => 30000],
            ['order_id' => 6, 'date' => '2025-01-06 14:45:00', 'payment_method' => 'Transferencia bancaria', 'amount' => 20000],
            ['order_id' => 9, 'date' => '2025-01-09 17:20:00', 'payment_method' => 'Tarjeta de débito', 'amount' => 10000],
            ['order_id' => 11, 'date' => '2025-01-11 18:10:00', 'payment_method' => 'Efectivo', 'amount' => 20000],
            ['order_id' => 14, 'date' => '2025-01-14 22:30:00', 'payment_method' => 'Tarjeta de crédito', 'amount' => 30000],
            ['order_id' => 16, 'date' => '2025-01-16 17:45:00', 'payment_method' => 'Transferencia bancaria', 'amount' => 15000],
            ['order_id' => 18, 'date' => '2025-01-18 18:20:00', 'payment_method' => 'Efectivo', 'amount' => 25000],
            ['order_id' => 21, 'date' => '2025-01-21 19:05:00', 'payment_method' => 'Tarjeta de débito', 'amount' => 22000],
            ['order_id' => 23, 'date' => '2025-01-23 20:10:00', 'payment_method' => 'Tarjeta de crédito', 'amount' => 2000],
            ['order_id' => 26, 'date' => '2025-01-26 21:15:00', 'payment_method' => 'Efectivo', 'amount' => 4000],
            ['order_id' => 28, 'date' => '2025-01-28 22:30:00', 'payment_method' => 'Transferencia bancaria', 'amount' => 28000],
            ['order_id' => 30, 'date' => '2025-01-30 23:45:00', 'payment_method' => 'Tarjeta de débito', 'amount' => 5000],
        ]);
    }
}
