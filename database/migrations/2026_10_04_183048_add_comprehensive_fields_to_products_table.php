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
        Schema::table('products', function (Blueprint $table) {
            // Categorization & Origin
            $table->foreignId('subcategory_id')->nullable()->after('category_id')->constrained('categories')->nullOnDelete();
            $table->string('product_type')->default('simple')->after('subcategory_id');
            $table->string('model_number')->nullable()->after('barcode');
            $table->string('manufacturer')->default('Soket Plus')->after('model_number');
            $table->string('country_of_origin')->default('Bangladesh')->after('manufacturer');

            // Pricing & Tax
            $table->decimal('sale_price', 10, 2)->nullable()->after('price');
            $table->decimal('tax_rate', 5, 2)->default(0.00)->after('cost_price');

            // Inventory & Physical Dimensions
            $table->string('stock_status')->default('in_stock')->after('low_stock_threshold');
            $table->decimal('weight', 8, 2)->nullable()->after('stock_status');
            $table->decimal('length', 8, 2)->nullable()->after('weight');
            $table->decimal('width', 8, 2)->nullable()->after('length');
            $table->decimal('height', 8, 2)->nullable()->after('width');

            // Warranty
            $table->boolean('warranty')->default(true)->after('height');

            // Electrical & Technical Specifications
            $table->json('features')->nullable()->after('specifications');
            $table->json('applications')->nullable()->after('features');
            $table->string('voltage')->nullable()->after('applications');
            $table->string('current')->nullable()->after('voltage');
            $table->string('frequency')->default('50/60 Hz')->after('current');
            $table->string('power')->nullable()->after('frequency');
            $table->string('material')->nullable()->after('power');
            $table->string('color')->nullable()->after('material');
            $table->string('size')->nullable()->after('color');

            // Media & Documents
            $table->string('video_url')->nullable()->after('size');
            $table->json('documents')->nullable()->after('datasheet_pdf');

            // SEO & Status Flags
            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->boolean('is_best_seller')->default(false)->after('is_featured');
            $table->boolean('is_new_arrival')->default(true)->after('is_best_seller');
            $table->timestamp('published_at')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id']);
            $table->dropColumn([
                'subcategory_id',
                'product_type',
                'model_number',
                'manufacturer',
                'country_of_origin',
                'sale_price',
                'tax_rate',
                'stock_status',
                'weight',
                'length',
                'width',
                'height',
                'warranty',
                'features',
                'applications',
                'voltage',
                'current',
                'frequency',
                'power',
                'material',
                'color',
                'size',
                'video_url',
                'documents',
                'meta_keywords',
                'is_best_seller',
                'is_new_arrival',
                'published_at',
            ]);
        });
    }
};
