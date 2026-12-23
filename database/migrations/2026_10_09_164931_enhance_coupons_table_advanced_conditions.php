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
        // 1. Enhance coupons table with advanced condition columns
        Schema::table('coupons', function (Blueprint $table) {
            // Modify type to support: percentage, fixed, free_shipping, buy_x_get_y
            // Note: Since some databases have enum restrictions, we can change/keep string column
            $table->string('type', 40)->default('percentage')->change();

            // Buy X Get Y parameters
            $table->integer('buy_x_qty')->nullable()->after('value');
            $table->integer('get_y_qty')->nullable()->after('buy_x_qty');
            $table->foreignId('get_y_product_id')->nullable()->after('get_y_qty')->constrained('products')->nullOnDelete();

            // Conditions
            $table->foreignId('specific_product_id')->nullable()->after('max_discount')->constrained('products')->nullOnDelete();
            $table->foreignId('specific_category_id')->nullable()->after('specific_product_id')->constrained('categories')->nullOnDelete();
            $table->foreignId('specific_brand_id')->nullable()->after('specific_category_id')->constrained('brands')->nullOnDelete();
            $table->foreignId('specific_user_id')->nullable()->after('specific_brand_id')->constrained('users')->nullOnDelete();

            $table->boolean('first_order_only')->default(false)->after('specific_user_id');
            $table->integer('per_customer_limit')->nullable()->after('usage_limit');
            $table->text('description')->nullable()->after('code');
        });

        // 2. Track usage per customer for per_customer_limit and first_order checks
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('customer_email')->nullable()->index();
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropForeign(['get_y_product_id']);
            $table->dropForeign(['specific_product_id']);
            $table->dropForeign(['specific_category_id']);
            $table->dropForeign(['specific_brand_id']);
            $table->dropForeign(['specific_user_id']);

            $table->dropColumn([
                'buy_x_qty',
                'get_y_qty',
                'get_y_product_id',
                'specific_product_id',
                'specific_category_id',
                'specific_brand_id',
                'specific_user_id',
                'first_order_only',
                'per_customer_limit',
                'description',
            ]);
        });
    }
};
