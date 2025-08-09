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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id_product')->on('products');
            $table->unsignedBigInteger('sales_id');
            $table->foreign('sales_id')->references('id_user')->on('users');
            $table->unsignedBigInteger('store_id')->nullable();
            $table->foreign('store_id')->references('id_store')->on('stores');
            $table->integer('quantity');
            $table->integer('total_price');
            $table->string('status')->default('pending');
            $table->string('payment_file')->nullable();
            $table->string('delivery_status')->default('pending');
            $table->date('delivery_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
