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
    Schema::table('orders', function (Blueprint $table) {

        $table->string('customer_name');
        $table->string('phone');
        $table->text('address');
        $table->decimal('subtotal', 10, 2);
        $table->decimal('delivery_fee', 10, 2);
        $table->decimal('total', 10, 2);
        $table->string('status')->default('pending');

    });
}

    /**
     * Reverse the migrations.
     */
     public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn([
            'customer_name',
            'phone',
            'address',
            'subtotal',
            'delivery_fee',
            'total',
            'status'
        ]);
    });
}
};
