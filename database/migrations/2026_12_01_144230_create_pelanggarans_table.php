<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori_pelanggaran')->restrictOnDelete();
            $table->unsignedInteger('poin');
            $table->date('tanggal_kejadian')->index();
            $table->string('waktu_kejadian', 20)->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->text('deskripsi');
            $table->foreignId('dicatat_oleh')->constrained('users')->restrictOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['tanggal_kejadian', 'siswa_id']);
            $table->index(['tanggal_kejadian', 'kategori_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran');
    }
};
