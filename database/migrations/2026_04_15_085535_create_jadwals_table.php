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
       Schema::create('jadwals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
    $table->date('tanggal');
    $table->time('waktu');
    $table->enum('status', ['pending','disetujui','ditolak'])->default('pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
