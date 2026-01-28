<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->time('check_in_start')->default('06:30:00');
            $table->time('check_in_end')->default('07:30:00');
            $table->time('check_out_start')->default('14:00:00');
            $table->time('check_out_end')->default('16:00:00');
            $table->time('late_tolerance')->default('00:15:00');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
