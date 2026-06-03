<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Order_detailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('order_details')->insert([
            ['order_id' => 1, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 1, 'product_id' => 2, 'quantity' => 3, 'subtotal' => 6000],
            ['order_id' => 1, 'product_id' => 3, 'quantity' => 4, 'subtotal' => 10000],
            ['order_id' => 2, 'product_id' => 4, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 3, 'product_id' => 5, 'quantity' => 1, 'subtotal' => 2500],
            ['order_id' => 4, 'product_id' => 11, 'quantity' => 5, 'subtotal' => 20000],
            ['order_id' => 4, 'product_id' => 9, 'quantity' => 1, 'subtotal' => 2500],
            ['order_id' => 4, 'product_id' => 7, 'quantity' => 1, 'subtotal' => 2500],
            ['order_id' => 5, 'product_id' => 7, 'quantity' => 7, 'subtotal' => 17500],
            ['order_id' => 6, 'product_id' => 10, 'quantity' => 10, 'subtotal' => 20000],
            ['order_id' => 7, 'product_id' => 9, 'quantity' => 2, 'subtotal' => 5000],
            ['order_id' => 8, 'product_id' => 10, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 9, 'product_id' => 10, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 9, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 9, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 10, 'product_id' => 5, 'quantity' => 1, 'subtotal' => 2500],
            ['order_id' => 11, 'product_id' => 1, 'quantity' => 10, 'subtotal' => 20000],
            ['order_id' => 12, 'product_id' => 2, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 13, 'product_id' => 4, 'quantity' => 6, 'subtotal' => 12000],
            ['order_id' => 14, 'product_id' => 11, 'quantity' => 5, 'subtotal' => 20000],
            ['order_id' => 14, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 14, 'product_id' => 2, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 14, 'product_id' => 10, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 15, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 4000],
            ['order_id' => 16, 'product_id' => 9, 'quantity' => 1, 'subtotal' => 2500],
            ['order_id' => 16, 'product_id' => 7, 'quantity' => 1, 'subtotal' => 2500],
            ['order_id' => 16, 'product_id' => 2, 'quantity' => 5, 'subtotal' => 10000],
            ['order_id' => 17, 'product_id' => 4, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 18, 'product_id' => 11, 'quantity' => 5, 'subtotal' => 20000],
            ['order_id' => 18, 'product_id' => 3, 'quantity' => 2, 'subtotal' => 5000],
            ['order_id' => 19, 'product_id' => 6, 'quantity' => 2, 'subtotal' => 6000],
            ['order_id' => 20, 'product_id' => 7, 'quantity' => 3, 'subtotal' => 7500],
            ['order_id' => 21, 'product_id' => 6, 'quantity' => 6, 'subtotal' => 18000],
            ['order_id' => 21, 'product_id' => 1, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 21, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 22, 'product_id' => 9, 'quantity' => 2, 'subtotal' => 5000],
            ['order_id' => 23, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 24, 'product_id' => 11, 'quantity' => 2, 'subtotal' => 8000],
            ['order_id' => 25, 'product_id' => 11, 'quantity' => 1, 'subtotal' => 4000],
            ['order_id' => 26, 'product_id' => 1, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 26, 'product_id' => 2, 'quantity' => 1, 'subtotal' => 2000],
            ['order_id' => 27, 'product_id' => 6, 'quantity' => 2, 'subtotal' => 12000],
            ['order_id' => 28, 'product_id' => 11, 'quantity' => 7, 'subtotal' => 28000],
            ['order_id' => 29, 'product_id' => 1, 'quantity' => 2, 'subtotal' => 4000],
            ['order_id' => 30, 'product_id' => 3, 'quantity' => 2, 'subtotal' => 5000],
        ]);
    }
}
