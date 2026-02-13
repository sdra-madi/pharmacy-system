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
        $table->foreignId('pharmacy_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();

        $table->enum('status', [
            'pending',
            'accepted',
            'rejected',
            'preparing',
            'shipped',
            'delivered',
            'cancelled'
        ])->default('pending');

        $table->enum('payment_method', ['cash_on_delivery', 'sham_cash']);
        $table->decimal('total_amount', 12, 2)->default(0);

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
