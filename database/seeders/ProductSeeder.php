<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            ['name' => 'Empanada de Carne', 'description' => 'Empanada rellena de carne de res sazonada.', 'image' => 'home/img/carne.png', 'price' => 2000],
            ['name' => 'Empanada de Pollo', 'description' => 'Empanada rellena de pollo desmenuzado.', 'image' => 'home/img/pollo.png', 'price' => 2000],
            ['name' => 'Empanada de Queso', 'description' => 'Empanada rellena de queso derretido.', 'image' => 'home/img/queso.png', 'price' => 2500],
            ['name' => 'Empanada de Champiñones', 'description' => 'Empanada con champiñones salteados y queso.', 'image' => 'home/img/champinones.png', 'price' => 2000],
            ['name' => 'Empanada de Jamón y Queso', 'description' => 'Empanada con jamón y queso derretido.', 'image' => 'home/img/jamonyqueso.png', 'price' => 2500],
            ['name' => 'Empanada de Chorizo', 'description' => 'Empanada rellena con chorizo picante.', 'image' => 'home/img/chorizo.png', 'price' => 3000],
            ['name' => 'Empanada de Espinaca y Queso', 'description' => 'Empanada con espinaca fresca y queso.', 'image' => 'home/img/espinacayqueso.png', 'price' => 2500],
            ['name' => 'Empanada de Atún', 'description' => 'Empanada con atún y especias.', 'image' => 'home/img/atun.png', 'price' => 3000],
            ['name' => 'Empanada Hawaiana', 'description' => 'Empanada con jamón, queso y piña.', 'image' => 'home/img/hawaiana.png', 'price' => 2500],
            ['name' => 'Empanada de Carne y Huevo', 'description' => 'Empanada rellena de carne y huevo duro.', 'image' => 'home/img/carneyhuevo.png', 'price' => 2000],
            ['name' => 'Empanada de Camarones', 'description' => 'Empanada con camarones al ajillo.', 'image' => 'home/img/camaron.png', 'price' => 4000],
        ]);
    }
}
