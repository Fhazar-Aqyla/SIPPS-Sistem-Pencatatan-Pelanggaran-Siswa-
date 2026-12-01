<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 20)->unique()->index();
            $table->string('nisn', 20)->nullable()->unique();
            $table->string('nama', 150)->index();
            $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tahun_angkatan', 10)->nullable();
            $table->string('ttl', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kontak_ortu', 60)->nullable();
            $table->enum('status', ['Aktif', 'Stop', 'Lulus'])->default('Aktif');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
