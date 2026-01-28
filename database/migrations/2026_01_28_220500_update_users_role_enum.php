<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update the enum to include 'intern'
        // We use raw SQL because modifying enums via Schema builder can be tricky with dependencies
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'employee', 'intern') DEFAULT 'intern'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum entries
        // Note: existing 'intern' values will cause issues if we strictly revert,
        // but for rollback purposes we define it.
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'employee') DEFAULT 'employee'");
    }
};
