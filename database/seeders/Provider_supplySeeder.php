<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Provider_supplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('provider_supplies')->insert([
            ['provider_id' => 1, 'supply_id' => 1],
            ['provider_id' => 1, 'supply_id' => 2],
            ['provider_id' => 2, 'supply_id' => 3],
            ['provider_id' => 2, 'supply_id' => 4],
            ['provider_id' => 3, 'supply_id' => 5],
            ['provider_id' => 3, 'supply_id' => 6],
            ['provider_id' => 4, 'supply_id' => 7],
            ['provider_id' => 4, 'supply_id' => 8],
            ['provider_id' => 5, 'supply_id' => 9],
            ['provider_id' => 5, 'supply_id' => 10],
            ['provider_id' => 6, 'supply_id' => 11],
            ['provider_id' => 6, 'supply_id' => 12],
            ['provider_id' => 7, 'supply_id' => 13],
            ['provider_id' => 7, 'supply_id' => 14],
            ['provider_id' => 8, 'supply_id' => 15],
            ['provider_id' => 8, 'supply_id' => 1],
            ['provider_id' => 9, 'supply_id' => 2],
            ['provider_id' => 9, 'supply_id' => 3],
            ['provider_id' => 10, 'supply_id' => 4],
            ['provider_id' => 10, 'supply_id' => 5],
            ['provider_id' => 11, 'supply_id' => 6],
            ['provider_idr' => 11, 'supply_id' => 7],
            ['provider_id' => 12, 'supply_id' => 8],
            ['provider_id' => 12, 'supply_id' => 9],
            ['provider_id' => 13, 'supply_id' => 10],
            ['provider_id' => 13, 'supply_id' => 11],
            ['provider_id' => 14, 'supply_id' => 12],
            ['provider_idr' => 14, 'supply_id' => 13],
            ['provider_id' => 15, 'supply_id' => 14],
            ['provider_id' => 15, 'supply_id' => 15],
        ]);
    }
}
