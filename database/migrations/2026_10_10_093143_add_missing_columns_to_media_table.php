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
        Schema::table('media', function (Blueprint $table) {
            if (!Schema::hasColumn('media', 'folder')) {
                $table->string('folder')->default('uploads')->after('file_path');
            }
            if (!Schema::hasColumn('media', 'width')) {
                $table->integer('width')->nullable()->after('size');
            }
            if (!Schema::hasColumn('media', 'height')) {
                $table->integer('height')->nullable()->after('width');
            }
            if (!Schema::hasColumn('media', 'alt_text')) {
                $table->string('alt_text')->nullable()->after('height');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['folder', 'width', 'height', 'alt_text']);
        });
    }
};
