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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade'); // Link to appointments
            $table->date('payment_date')->nullable(); // Date of payment
            $table->string('payment_mode')->nullable(); // Cash, Card, UPI, etc.
            $table->string('transaction_id')->nullable(); // Payment transaction ID
            $table->decimal('total_amount', 10, 2); // Total invoice amount
            $table->decimal('tax_amount', 10, 2)->default(0.00); // Tax amount
            $table->decimal('discount', 10, 2)->default(0.00); // Discount applied
            $table->decimal('subtotal', 10, 2); // Subtotal (total - discount + tax)
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
