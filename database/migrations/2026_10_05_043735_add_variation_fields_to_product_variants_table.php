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
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('color')->nullable();
            $table->string('size')->nullable();
            $table->string('pack_size')->nullable();
            $table->string('amp_rating')->nullable();
            $table->string('voltage')->nullable();
            $table->string('wattage')->nullable();
            $table->string('model')->nullable();
            $table->string('finish')->nullable();
            $table->integer('quantity_in_pack')->nullable();
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('image_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn([
                'color', 'size', 'pack_size', 'amp_rating', 'voltage', 'wattage',
                'model', 'finish', 'quantity_in_pack', 'sale_price', 'weight', 'image_path'
            ]);
        });
    }
};
