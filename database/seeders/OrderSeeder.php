<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('orders')->insert([
            ['user_id' => 6, 'date' => '2025-01-01 08:30:00', 'status' => 'completado'],
            ['user_id' => 7, 'date' => '2025-01-02 09:15:00', 'status' => 'pendiente'],
            ['user_id' => 8, 'date' => '2025-01-03 10:45:00', 'status' => 'cancelado'],
            ['user_id' => 9, 'date' => '2025-01-04 11:20:00', 'status' => 'completado'],
            ['user_id' => 10, 'date' => '2025-01-05 12:10:00', 'status' => 'pendiente'],
            ['user_id' => 11, 'date' => '2025-01-06 13:50:00', 'status' => 'completado'],
            ['user_id' => 12, 'date' => '2025-01-07 14:30:00', 'status' => 'pendiente'],
            ['user_id' => 13, 'date' => '2025-01-08 15:00:00', 'status' => 'cancelado'],
            ['user_id' => 14, 'date' => '2025-01-09 16:40:00', 'status' => 'completado'],
            ['user_id' => 15, 'date' => '2025-01-10 17:25:00', 'status' => 'pendiente'],
            ['user_id' => 6, 'date' => '2025-01-11 18:00:00', 'status' => 'completado'],
            ['user_id' => 7, 'date' => '2025-01-12 19:15:00', 'status' => 'pendiente'],
            ['user_id' => 8, 'date' => '2025-01-13 20:05:00', 'status' => 'cancelado'],
            ['user_id' => 9, 'date' => '2025-01-14 21:10:00', 'status' => 'completado'],
            ['user_id' => 10, 'date' => '2025-01-15 22:30:00', 'status' => 'pendiente'],
            ['user_id' => 11, 'date' => '2025-01-16 08:45:00', 'status' => 'completado'],
            ['user_id' => 12, 'date' => '2025-01-17 09:20:00', 'status' => 'pendiente'],
            ['user_id' => 13, 'date' => '2025-01-18 10:55:00', 'status' => 'completado'],
            ['user_id' => 14, 'date' => '2025-01-19 11:35:00', 'status' => 'pendiente'],
            ['user_id' => 15, 'date' => '2025-01-20 12:45:00', 'status' => 'cancelado'],
            ['user_id' => 6, 'date' => '2025-01-21 13:20:00', 'status' => 'completado'],
            ['user_id' => 7, 'date' => '2025-01-22 14:15:00', 'status' => 'pendiente'],
            ['user_id' => 8, 'date' => '2025-01-23 15:35:00', 'status' => 'completado'],
            ['user_id' => 9, 'date' => '2025-01-24 16:50:00', 'status' => 'pendiente'],
            ['user_id' => 10, 'date' => '2025-01-25 17:30:00', 'status' => 'cancelado'],
            ['user_id' => 11, 'date' => '2025-01-26 18:10:00', 'status' => 'completado'],
            ['user_id' => 12, 'date' => '2025-01-27 19:45:00', 'status' => 'pendiente'],
            ['user_id' => 13, 'date' => '2025-01-28 20:55:00', 'status' => 'completado'],
            ['user_id' => 14, 'date' => '2025-01-29 21:40:00', 'status' => 'pendiente'],
            ['user_id' => 15, 'date' => '2025-01-30 22:20:00', 'status' => 'completado'],
        ]);
    }
}