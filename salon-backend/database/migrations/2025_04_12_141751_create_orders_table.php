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
        $table->id();
        $table->string('order_number')->unique();

        // Foreign keys
        $table->unsignedBigInteger('customer_id');
        $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');

        // Optional cart reference (moved here)
        $table->unsignedBigInteger('cart_id')->nullable();
        $table->foreign('cart_id')->references('id')->on('carts')->onDelete('set null');

        // Payment & status
        $table->enum('payment_method', ['cod', 'card', 'razorpay']);
        $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])->default('pending');

        // Shipping / address details
        $table->string('first_name');
        $table->string('last_name');
        $table->string('phone');
        $table->string('email');
        $table->string('address');
        $table->string('city');
        $table->string('state');
        $table->string('zipcode');
        $table->string('country');

        $table->text('order_notes')->nullable();

        $table->timestamps();
    });

    Schema::create('order_items', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('order_id');
        $table->unsignedBigInteger('product_id');
        $table->unsignedBigInteger('cart_item_id')->nullable(); // cart_id removed

        $table->integer('quantity');
        $table->decimal('price', 10, 2);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('total', 10, 2); // (price - discount) * quantity

        $table->enum('item_status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
        $table->date('expected_delivery_date')->nullable();

        $table->timestamps();

        $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        $table->foreign('cart_item_id')->references('id')->on('cart_items')->onDelete('set null');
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
