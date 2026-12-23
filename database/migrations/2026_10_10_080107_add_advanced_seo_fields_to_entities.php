<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Products: Has meta_title, meta_description already
        Schema::table('products', function (Blueprint $table) {
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index, follow');
            $table->text('schema_script')->nullable();
        });

        // Categories: Missing all
        Schema::table('categories', function (Blueprint $table) {
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index, follow');
            $table->text('schema_script')->nullable();
        });

        // Brands: Missing all
        Schema::table('brands', function (Blueprint $table) {
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index, follow');
            $table->text('schema_script')->nullable();
        });

        // Posts: Has meta_title, meta_description, meta_keywords already
        Schema::table('posts', function (Blueprint $table) {
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index, follow');
            $table->text('schema_script')->nullable();
        });

        // Pages: Has meta_title, meta_description already
        Schema::table('pages', function (Blueprint $table) {
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots')->default('index, follow');
            $table->text('schema_script')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['canonical_url', 'og_title', 'og_description', 'og_image', 'robots', 'schema_script']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_description', 'og_image', 'robots', 'schema_script']);
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_description', 'og_image', 'robots', 'schema_script']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['canonical_url', 'og_title', 'og_description', 'og_image', 'robots', 'schema_script']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['canonical_url', 'og_title', 'og_description', 'og_image', 'robots', 'schema_script']);
        });
    }
};
