
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_magang', function (Blueprint $table) {
            $table->id();

            // Relasi dengan persyaratan dokumen
            $table->foreignId('persyaratan_magang_id')
                ->constrained('persyaratan_magang')
                ->cascadeOnDelete();

            // Dokumen dapat dimiliki pengajuan atau peserta
            $table->foreignId('pengajuan_magang_id')
                ->nullable()
                ->constrained('pengajuan_magang')
                ->cascadeOnDelete();

            $table->foreignId('peserta_magang_id')
                ->nullable()
                ->constrained('peserta_magang')
                ->cascadeOnDelete();

            // Informasi file
            $table->string('nama_file');
            $table->string('path_file');

            // Pemeriksaan dokumen oleh admin
            $table->enum('status_verifikasi', [
                'menunggu',
                'valid',
                'perlu_perbaikan'
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_magang');
    }
};
