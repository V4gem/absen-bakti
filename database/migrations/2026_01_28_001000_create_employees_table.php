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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nik')->unique(); // Nomor Induk Karyawan
            $table->string('nama');
            $table->string('jabatan'); // Posisi/Jabatan
            $table->string('departemen')->nullable(); // Departemen
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->date('tanggal_masuk')->nullable(); // Tanggal masuk kerja
            $table->enum('status', ['aktif', 'nonaktif', 'cuti'])->default('aktif');
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();

            $table->index('nik');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
