<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Provider_invoice_detailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('provider_invoice_details')->insert([
            ['provider_invoice_id' => 1, 'supply_id' => 1, 'quantity' => 10, 'subtotal' => 700000],
            ['provider_invoice_id' => 1, 'supply_id' => 2, 'quantity' => 5, 'subtotal' => 100000],
            
            ['provider_invoice_id' => 2, 'supply_id' => 3, 'quantity' => 8, 'subtotal' => 168000],
            ['provider_invoice_id' => 2, 'supply_id' => 4, 'quantity' => 6, 'subtotal' => 120000],
            
            ['provider_invoice_id' => 3, 'supply_id' => 5, 'quantity' => 10, 'subtotal' => 200000],
            ['provider_invoice_id' => 3, 'supply_id' => 6, 'quantity' => 7, 'subtotal' => 175000],
            
            ['provider_invoice_id' => 4, 'supply_id' => 7, 'quantity' => 8, 'subtotal' => 240000],
            ['provider_invoice_id' => 4, 'supply_id' => 8, 'quantity' => 5, 'subtotal' => 50000],
            
            ['provider_invoice_id' => 5, 'supply_id' => 9, 'quantity' => 10, 'subtotal' => 50000],
            ['provider_invoice_id' => 5, 'supply_id' => 10, 'quantity' => 8, 'subtotal' => 19200],
            
            ['provider_invoice_id' => 6, 'supply_id' => 11, 'quantity' => 10, 'subtotal' => 130000],
            ['provider_invoice_id' => 6, 'supply_id' => 12, 'quantity' => 5, 'subtotal' => 150000],
            
            ['provider_invoice_id' => 7, 'supply_id' => 13, 'quantity' => 12, 'subtotal' => 27600],
            ['provider_invoice_id' => 7, 'supply_id' => 14, 'quantity' => 10, 'subtotal' => 23000],
            
            ['provider_invoice_id' => 8, 'supply_id' => 15, 'quantity' => 8, 'subtotal' => 16000],
            ['provider_invoice_id' => 8, 'supply_id' => 16, 'quantity' => 15, 'subtotal' => 30000],
            
            ['provider_invoice_id' => 9, 'supply_id' => 17, 'quantity' => 5, 'subtotal' => 10000],
            ['provider_invoice_id' => 9, 'supply_id' => 18, 'quantity' => 3, 'subtotal' => 60000],
            
            ['provider_invoice_id' => 10, 'supply_id' => 1, 'quantity' => 7, 'subtotal' => 490000],
            ['provider_invoice_id' => 10, 'supply_id' => 2, 'quantity' => 4, 'subtotal' => 80000],
            
            ['provider_invoice_id' => 11, 'supply_id' => 3, 'quantity' => 6, 'subtotal' => 126000],
            ['provider_invoice_id' => 11, 'supply_id' => 4, 'quantity' => 8, 'subtotal' => 160000],
            
            ['provider_invoice_id' => 12, 'supply_id' => 5, 'quantity' => 10, 'subtotal' => 200000],
            ['provider_invoice_id' => 12, 'supply_id' => 6, 'quantity' => 6, 'subtotal' => 150000],
            
            ['provider_invoice_id' => 13, 'supply_id' => 7, 'quantity' => 5, 'subtotal' => 150000],
            ['provider_invoice_id' => 13, 'supply_id' => 8, 'quantity' => 7, 'subtotal' => 70000],
            
            ['provider_invoice_id' => 14, 'supply_id' => 9, 'quantity' => 10, 'subtotal' => 50000],
            ['provider_invoice_id' => 14, 'supply_id' => 10, 'quantity' => 12, 'subtotal' => 28800],
            
            ['provider_invoice_id' => 15, 'supply_id' => 11, 'quantity' => 15, 'subtotal' => 195000],
            ['provider_invoice_id' => 15, 'supply_id' => 12, 'quantity' => 8, 'subtotal' => 240000],
        ]);
    }
}


