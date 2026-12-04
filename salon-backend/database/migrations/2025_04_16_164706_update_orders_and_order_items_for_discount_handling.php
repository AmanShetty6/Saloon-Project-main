<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Update orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('sub_total', 10, 2)->after('order_notes');
            $table->decimal('total', 10, 2)->after('sub_total');
            $table->unsignedBigInteger('promo_code_id')->nullable()->after('total');

            $table->foreign('promo_code_id')
                  ->references('id')
                  ->on('promo_codes')
                  ->onDelete('set null');
        });

        // Remove discount column from order_items
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('discount');
        });
    }

    public function down()
    {
        // Revert changes in orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['promo_code_id']);
            $table->dropColumn(['sub_total', 'total', 'promo_code_id']);
        });

        // Add discount back to order_items
        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('discount', 10, 2)->default(0);
        });
    }

};
