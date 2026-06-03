<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('recipes')->insert([
            ['product_id' => 1, 'quantity' => 10],
            ['product_id' => 2, 'quantity' => 10],
            ['product_id' => 3, 'quantity' => 10],
            ['product_id' => 4, 'quantity' => 10],
            ['product_id' => 5, 'quantity' => 10],
            ['product_id' => 6, 'quantity' => 10],
            ['product_id' => 7, 'quantity' => 10],
            ['product_id' => 8, 'quantity' => 10],
            ['product_id' => 9, 'quantity' => 10],
            ['product_id' => 10, 'quantity' => 10],
            ['product_id' => 11, 'quantity' => 10],
        ]);
    }
}
