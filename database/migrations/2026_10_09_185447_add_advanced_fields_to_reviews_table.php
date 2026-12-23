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
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('title')->nullable()->after('rating');
            $table->json('images')->nullable()->after('comment');
            $table->string('video_url')->nullable()->after('images');
            $table->enum('status', ['pending', 'approved', 'rejected', 'hidden'])->default('pending')->after('is_verified_purchase');
            $table->boolean('is_featured')->default(false)->after('status');
            $table->dropColumn('is_approved');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false);
            $table->dropColumn(['title', 'images', 'video_url', 'status', 'is_featured']);
        });
    }
};
