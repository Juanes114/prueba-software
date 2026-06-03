<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class User_invoice_detailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_invoice_details')->insert([
            ['user_invoice_id' => 1, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000], // order_id: 1
            ['user_invoice_id' => 1, 'product_id' => 2, 'quantity' => 3, 'subtotal' => 6000],
            ['user_invoice_id' => 1, 'product_id' => 3, 'quantity' => 4, 'subtotal' => 10000],

            ['user_invoice_id' => 2, 'product_id' => 11, 'quantity' => 5, 'subtotal' => 20000], // order_id: 4
            ['user_invoice_id' => 2, 'product_id' => 9, 'quantity' => 1, 'subtotal' => 2500],
            ['user_invoice_id' => 2, 'product_id' => 7, 'quantity' => 1, 'subtotal' => 2500],

            ['user_invoice_id' => 3, 'product_id' => 10, 'quantity' => 10, 'subtotal' => 20000], // order_id: 6

            ['user_invoice_id' => 4, 'product_id' => 10, 'quantity' => 2, 'subtotal' => 4000], // order_id: 9
            ['user_invoice_id' => 4, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000],
            ['user_invoice_id' => 4, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],

            ['user_invoice_id' => 5, 'product_id' => 1, 'quantity' => 10, 'subtotal' => 20000], // order_id: 11

            ['user_invoice_id' => 6, 'product_id' => 11, 'quantity' => 5, 'subtotal' => 20000], // order_id: 14
            ['user_invoice_id' => 6, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000],
            ['user_invoice_id' => 6, 'product_id' => 2, 'quantity' => 2, 'subtotal' => 4000],
            ['user_invoice_id' => 6, 'product_id' => 10, 'quantity' => 1, 'subtotal' => 2000],

            ['user_invoice_id' => 7, 'product_id' => 9, 'quantity' => 1, 'subtotal' => 2500], // order_id: 16
            ['user_invoice_id' => 7, 'product_id' => 7, 'quantity' => 1, 'subtotal' => 2500],
            ['user_invoice_id' => 7, 'product_id' => 2, 'quantity' => 5, 'subtotal' => 10000],

            ['user_invoice_id' => 8, 'product_id' => 11, 'quantity' => 5, 'subtotal' => 20000], // order_id: 18
            ['user_invoice_id' => 8, 'product_id' => 3, 'quantity' => 2, 'subtotal' => 5000],

            ['user_invoice_id' => 9, 'product_id' => 6, 'quantity' => 6, 'subtotal' => 18000], // order_id: 21
            ['user_invoice_id' => 9, 'product_id' => 1, 'quantity' => 1, 'subtotal' => 2000],
            ['user_invoice_id' => 9, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],

            ['user_invoice_id' => 10, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000], // order_id: 23

            ['user_invoice_id' => 11, 'product_id' => 1, 'quantity' => 1, 'subtotal' => 2000], // order_id: 26
            ['user_invoice_id' => 11, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],

            ['user_invoice_id' => 12, 'product_id' => 11, 'quantity' => 7, 'subtotal' => 28000], // order_id: 28

            ['user_invoice_id' => 13, 'product_id' => 3, 'quantity' => 2, 'subtotal' => 5000], // order_id: 30
        ]);
    }
}
