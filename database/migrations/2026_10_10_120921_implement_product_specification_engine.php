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
        Schema::table('categories', function (Blueprint $table) {
            $table->json('attributes_schema')->nullable()->after('is_active');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'voltage', 'current', 'frequency', 'power', 
                'material', 'color', 'size', 'warranty_period'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('voltage')->nullable();
            $table->string('current')->nullable();
            $table->string('frequency')->nullable();
            $table->string('power')->nullable();
            $table->string('material')->nullable();
            $table->string('color')->nullable();
            $table->string('size')->nullable();
            $table->string('warranty_period')->default('1 Year Manufacturer Warranty');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('attributes_schema');
        });
    }
};
