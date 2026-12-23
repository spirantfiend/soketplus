<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify enum to include 'sub_admin' or change to varchar(50) for future extensibility
        DB::statement("ALTER TABLE `admins` MODIFY COLUMN `role` ENUM('super_admin', 'sub_admin', 'manager', 'fulfillment', 'support') DEFAULT 'manager'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `admins` MODIFY COLUMN `role` ENUM('super_admin', 'manager', 'fulfillment', 'support') DEFAULT 'manager'");
    }
};
