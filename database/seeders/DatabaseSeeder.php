<?php

namespace Database\Seeders;

use App\Models\Provider_invoice;
use App\Models\Provider_invoice_detail;
use App\Models\Recipe;
use App\Models\User;
use App\Models\User_invoice_detail;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
            SupplySeeder::class,
            ProviderSeeder::class,
            OrderSeeder::class,
            Order_detailSeeder::class,
            PaymentSeeder::class,
            Provider_supplySeeder::class,
            RecipeSeeder::class,
            Recipe_supplySeeder::class,
            InventorySeeder::class,
            User_invoiceSeeder::class,
            User_invoice_detailSeeder::class,
            Provider_invoiceSeeder::class,
            Provider_invoice_detailSeeder::class,
        ]);
    }
}
