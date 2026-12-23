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
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('subject', 190)->nullable()->after('phone');
            $table->text('admin_notes')->nullable()->after('message');
            $table->timestamp('replied_at')->nullable()->after('is_read');
            $table->string('ip_address', 45)->nullable()->after('replied_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['phone', 'subject', 'admin_notes', 'replied_at', 'ip_address']);
        });
    }
};
