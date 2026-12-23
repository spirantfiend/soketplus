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
        // 1. Promotions table supporting 8 promotional campaign types
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('badge_text')->nullable(); // e.g. "HOT DEAL", "EID SALE", "BOGO", "SAVE 20%"

            // Promotion Type:
            // flash_sale, category_sale, product_sale, seasonal_sale, new_customer_discount, first_order_offer, free_shipping, bundle_offer
            $table->string('type', 50);

            // Discount configuration
            $table->enum('discount_type', ['percentage', 'fixed', 'bundle_price', 'free_shipping'])->default('percentage');
            $table->decimal('discount_value', 10, 2)->default(0);

            // Conditions & scope
            $table->decimal('min_order_amount', 10, 2)->nullable();
            $table->decimal('max_discount_cap', 10, 2)->nullable();

            $table->foreignId('specific_category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('specific_brand_id')->nullable()->constrained('brands')->nullOnDelete();

            // Bundle Offer specific configuration
            $table->decimal('bundle_price', 10, 2)->nullable(); // Fixed special bundle price

            // Scheduling & Status
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('display_order')->default(0);

            $table->timestamps();
        });

        // 2. Pivot table linking promotions to specific products (for Product Sale, Flash Sale, or Bundle items)
        Schema::create('promotion_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained('promotions')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('special_price', 10, 2)->nullable();
            $table->integer('required_quantity')->default(1); // for bundle packages
            $table->timestamps();

            $table->unique(['promotion_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_product');
        Schema::dropIfExists('promotions');
    }
};
