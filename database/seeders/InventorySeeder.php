<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('inventories')->insert([
            ['supply_id' => 1, 'available_quantity' => 35000],
            ['supply_id' => 2, 'available_quantity' => 10000],
            ['supply_id' => 3, 'available_quantity' => 12500],
            ['supply_id' => 4, 'available_quantity' => 11800],
            ['supply_id' => 5, 'available_quantity' => 11500],
            ['supply_id' => 6, 'available_quantity' => 12000],
            ['supply_id' => 7, 'available_quantity' => 11700],
            ['supply_id' => 8, 'available_quantity' => 13000],
            ['supply_id' => 9, 'available_quantity' => 12200],
            ['supply_id' => 10, 'available_quantity' => 12500],
            ['supply_id' => 11, 'available_quantity' => 12700],
            ['supply_id' => 12, 'available_quantity' => 11500],
            ['supply_id' => 13, 'available_quantity' => 12400],
            ['supply_id' => 14, 'available_quantity' => 12800],
            ['supply_id' => 15, 'available_quantity' => 13100],
            ['supply_id' => 16, 'available_quantity' => 1500],
            ['supply_id' => 17, 'available_quantity' => 1300], 
            ['supply_id' => 18, 'available_quantity' => 110000], 
        ]);
    }
}
