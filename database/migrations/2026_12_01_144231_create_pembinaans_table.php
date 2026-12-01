<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembinaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('pelanggaran_id')->nullable()->constrained('pelanggaran')->nullOnDelete();
            $table->date('tanggal_pembinaan')->index();
            $table->string('waktu_pembinaan', 20)->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->string('jenis_pembinaan', 100);
            $table->foreignId('pembina_id')->constrained('users')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->text('hasil_pembinaan')->nullable();
            $table->enum('status', ['Selesai', 'Tindak Lanjut'])->default('Tindak Lanjut');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembinaan');
    }
};
