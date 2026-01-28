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
        // Drop the old employees table
        Schema::dropIfExists('employees');

        // Create new interns table with internship-specific fields
        Schema::create('interns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nim')->unique(); // Nomor Induk Mahasiswa
            $table->string('nama');
            $table->string('divisi'); // Divisi penempatan
            $table->string('institusi')->nullable(); // Asal universitas/sekolah
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->date('periode_mulai')->nullable(); // Tanggal mulai magang
            $table->date('periode_selesai')->nullable(); // Tanggal selesai magang
            $table->string('pembimbing')->nullable(); // Pembimbing dari perusahaan
            $table->enum('status', ['aktif', 'nonaktif', 'selesai'])->default('aktif');
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();

            $table->index('nim');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interns');

        // Recreate the original employees table
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nik')->unique();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('departemen')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->date('tanggal_masuk')->nullable();
            $table->enum('status', ['aktif', 'nonaktif', 'cuti'])->default('aktif');
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();

            $table->index('nik');
            $table->index('status');
        });
    }
};
