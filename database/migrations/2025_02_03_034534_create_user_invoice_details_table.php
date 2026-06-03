<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_invoice_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_invoice_id');
            $table->foreign('user_invoice_id')->references('id')->on('user_invoices')->onDelete('cascade');;
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');;
            $table->decimal('subtotal', 15, 2);
            $table->integer('quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_invoice_details');
    }
};
