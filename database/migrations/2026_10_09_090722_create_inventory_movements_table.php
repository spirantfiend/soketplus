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
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('admins')->nullOnDelete(); // Admin who made the change, if any
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete(); // Associated order, if any
            
            $table->string('type'); // purchase, sale, return, damage, manual_adjustment, reserved
            $table->integer('quantity'); // Positive for addition, negative for deduction
            $table->integer('previous_stock')->default(0);
            $table->integer('new_stock')->default(0);
            
            $table->string('reference_number')->nullable(); // e.g. PO-1234, INV-9876
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
