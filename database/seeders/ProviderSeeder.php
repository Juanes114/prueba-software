<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('providers')->insert([
            ['name' => 'Distribuidora de Harinas S.A.', 'phone' => '3012345678', 'email' => 'contacto@harinassa.com'],
            ['name' => 'Carnes del Valle', 'phone' => '3029876543', 'email' => 'ventas@carnesvalle.com'],
            ['name' => 'Aves y Derivados Ltda.', 'phone' => '3156789123', 'email' => 'info@avesyderivados.com'],
            ['name' => 'Lácteos Los Andes', 'phone' => '3167894561', 'email' => 'contacto@lacteosandes.com'],
            ['name' => 'Hongos Gourmet', 'phone' => '3174567890', 'email' => 'ventas@hongosgourmet.com'],
            ['name' => 'Cárnicos del Sur', 'phone' => '3186541239', 'email' => 'info@carnicossur.com'],
            ['name' => 'Verduras Frescas S.A.S.', 'phone' => '3199876543', 'email' => 'contacto@verdurasfrescas.com'],
            ['name' => 'Pescados y Mariscos Caribe', 'phone' => '3201239874', 'email' => 'ventas@pescadoscaribe.com'],
            ['name' => 'Conservas La Tradición', 'phone' => '3214567890', 'email' => 'info@conservastradicion.com'],
            ['name' => 'Granos y Legumbres Selectos', 'phone' => '3227894561', 'email' => 'contacto@granosselectos.com'],
            ['name' => 'Frutas Exóticas del Valle', 'phone' => '3236547891', 'email' => 'ventas@frutasexoticas.com'],
            ['name' => 'Huevos San Juan', 'phone' => '3249871234', 'email' => 'info@huevossanjuan.com'],
            ['name' => 'Dulces y Conservas Gourmet', 'phone' => '3256789012', 'email' => 'contacto@dulcesgourmet.com'],
            ['name' => 'Empaques y Suministros S.A.', 'phone' => '3267890123', 'email' => 'ventas@empaquesysum.com'],
            ['name' => 'Aceites y Especias del Mundo', 'phone' => '3278901234', 'email' => 'info@aceitesyespecias.com'],
        ]);
        
    }
}

