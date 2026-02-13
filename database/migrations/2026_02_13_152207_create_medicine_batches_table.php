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
       Schema::create('medicine_batches', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medicine_id')->constrained()->cascadeOnDelete();
        $table->string('batch_number'); // رقم التشغيلة
        $table->date('expiry_date');
        $table->decimal('price', 10, 2);
        $table->integer('quantity'); // الكمية المتوفرة
        $table->integer('minimum_order_quantity')->default(1);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicine_batches');
    }
};
