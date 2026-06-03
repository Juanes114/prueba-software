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
        Schema::create('provider_invoice_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('provider_invoice_id');
            $table->foreign('provider_invoice_id')->references('id')->on('provider_invoices')->onDelete('cascade');;
            $table->unsignedBigInteger('supply_id');
            $table->foreign('supply_id')->references('id')->on('supplies')->onDelete('cascade');;
            $table->integer('quantity');
            $table->decimal('subtotal', 15, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_invoice_details');
    }
};
