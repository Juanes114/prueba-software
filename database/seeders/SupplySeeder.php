<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('supplies')->insert([
            ['name' => 'Harina de maíz', 'unit_price' => 70000],
            ['name' => 'Carne de res molida', 'unit_price' => 20000],
            ['name' => 'Pollo desmenuzado', 'unit_price' => 21000],
            ['name' => 'Queso mozzarella', 'unit_price' => 20000],
            ['name' => 'Champiñones', 'unit_price' => 20000],
            ['name' => 'Jamón', 'unit_price' => 25000],
            ['name' => 'Chorizo', 'unit_price' => 30000],
            ['name' => 'Espinaca', 'unit_price' => 10000],
            ['name' => 'Atún en lata', 'unit_price' => 5000],
            ['name' => 'Piña en trozos', 'unit_price' => 2400],
            ['name' => 'Huevo', 'unit_price' => 13000],
            ['name' => 'Camarones', 'unit_price' => 30000],
            ['name' => 'Pimentón rojo', 'unit_price' => 2300],
            ['name' => 'Frijoles refritos', 'unit_price' => 2300],
            ['name' => 'Plátano maduro', 'unit_price' => 2000],
            ['name' => 'Sal', 'unit_price' => 2000],
            ['name' => 'Pimienta', 'unit_price' => 2000],
            ['name' => 'Aceite', 'unit_price' => 20000],
        ]);
    }
}
