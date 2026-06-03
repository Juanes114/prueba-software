<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Recipe_supplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('recipe_supplies')->insert([
            // carne
            ['recipe_id' => 1, 'supply_id' => 1, 'quantity' => 800], // Harina
            ['recipe_id' => 1, 'supply_id' => 2, 'quantity' => 1250], // Carne)
            ['recipe_id' => 1, 'supply_id' => 16, 'quantity' => 50],  // Sal
            ['recipe_id' => 1, 'supply_id' => 17, 'quantity' => 20],  // Pimienta
            ['recipe_id' => 1, 'supply_id' => 18, 'quantity' => 50], // Aceite

            // pollo
            ['recipe_id' => 2, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 2, 'supply_id' => 3, 'quantity' => 1500],
            ['recipe_id' => 2, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 2, 'supply_id' => 17, 'quantity' => 20],
            ['recipe_id' => 2, 'supply_id' => 18, 'quantity' => 50],

            // queso
            ['recipe_id' => 3, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 3, 'supply_id' => 4, 'quantity' => 1500],
            ['recipe_id' => 3, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 3, 'supply_id' => 18, 'quantity' => 50],

            // champiñones
            ['recipe_id' => 4, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 4, 'supply_id' => 5, 'quantity' => 900],
            ['recipe_id' => 4, 'supply_id' => 4, 'quantity' => 750],
            ['recipe_id' => 4, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 4, 'supply_id' => 18, 'quantity' => 50],

            // jamon y Queso
            ['recipe_id' => 5, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 5, 'supply_id' => 6, 'quantity' => 950],
            ['recipe_id' => 5, 'supply_id' => 4, 'quantity' => 780],
            ['recipe_id' => 5, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 5, 'supply_id' => 18, 'quantity' => 50],

            // chorizo
            ['recipe_id' => 6, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 6, 'supply_id' => 7, 'quantity' => 1250],
            ['recipe_id' => 6, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 6, 'supply_id' => 18, 'quantity' => 50],

            // espinaca y queso
            ['recipe_id' => 7, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 7, 'supply_id' => 8, 'quantity' => 1500],
            ['recipe_id' => 7, 'supply_id' => 4, 'quantity' => 1500],
            ['recipe_id' => 7, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 7, 'supply_id' => 18, 'quantity' => 50],

            //Atun
            ['recipe_id' => 8, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 8, 'supply_id' => 9, 'quantity' => 1250],
            ['recipe_id' => 8, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 8, 'supply_id' => 18, 'quantity' => 50],

            //Hawaiana
            ['recipe_id' => 9, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 9, 'supply_id' => 6, 'quantity' => 500],
            ['recipe_id' => 9, 'supply_id' => 4, 'quantity' => 350],
            ['recipe_id' => 9, 'supply_id' => 10, 'quantity' => 300],
            ['recipe_id' => 9, 'supply_id' => 18, 'quantity' => 50],

            //Carne y Huevo
            ['recipe_id' => 10, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 10, 'supply_id' => 2, 'quantity' => 800],
            ['recipe_id' => 10, 'supply_id' => 11, 'quantity' => 4],
            ['recipe_id' => 10, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 10, 'supply_id' => 18, 'quantity' => 50],

            //Camarones
            ['recipe_id' => 11, 'supply_id' => 1, 'quantity' => 800],
            ['recipe_id' => 11, 'supply_id' => 12, 'quantity' => 1500],
            ['recipe_id' => 11, 'supply_id' => 16, 'quantity' => 50],
            ['recipe_id' => 11, 'supply_id' => 17, 'quantity' => 20],
            ['recipe_id' => 11, 'supply_id' => 18, 'quantity' => 50],
        ]);
    }
}
