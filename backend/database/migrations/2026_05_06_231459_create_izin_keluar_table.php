<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('izin_keluar')) {
            Schema::create('izin_keluar', function (Blueprint $table) {
                $table->id();
                $table->string('nis');
                $table->string('nama');
                $table->string('kelas');
                $table->string('alasan');
                $table->text('keterangan')->nullable();
                $table->time('jam_keluar');
                $table->time('jam_kembali')->nullable();
                $table->enum('status_kembali', ['Belum Kembali', 'Sudah Kembali'])->default('Belum Kembali');
                $table->string('dicatat_oleh')->nullable(); // nama guru piket
                $table->date('tanggal');
                $table->timestamps();

                $table->index(['kelas', 'tanggal']);
                $table->index(['nis', 'tanggal']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('izin_keluar');
    }
};
