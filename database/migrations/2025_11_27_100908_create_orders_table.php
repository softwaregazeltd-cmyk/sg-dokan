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

            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // who made the sale (shop owner)

            $table->string('customer_name')->nullable();    // optional
            $table->string('customer_phone')->nullable();   // optional

            $table->decimal('subtotal', 10, 2);             // sum of line totals before discount
            $table->decimal('discount', 10, 2)->default(0); // total discount applied
            $table->decimal('total', 10, 2);                // final amount after discount

            $table->enum('payment_method', ['cash', 'card', 'mobile', 'other'])->default('cash');

            $table->timestamp('sold_at')->nullable();       // sale date/time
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
