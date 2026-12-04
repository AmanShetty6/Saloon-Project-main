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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
    
            // Payment method
    
            // Razorpay details
            $table->string('razorpay_payment_id')->nullable();
            $table->string('razorpay_order_id')->nullable();
            $table->string('razorpay_signature')->nullable();
    
            // Card details (optional, store securely or just last 4 digits for records)
            $table->string('card_number')->nullable(); // Recommend last 4 digits only
            $table->string('card_expiry')->nullable(); // MM/YY
            $table->string('card_cvv')->nullable(); // Optional, not secure to store full CVV
    
            // Payment status
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
    
            $table->decimal('amount', 10, 2);
    
            $table->timestamps();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
