
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persyaratan_pkl', function (Blueprint $table) {
            $table->id();

            // Informasi persyaratan
            $table->string('nama_persyaratan');
            $table->text('deskripsi')->nullable();

            // Target dokumen: pengajuan atau peserta
            $table->string('target');

            // Format file yang diperbolehkan
            $table->json('format_file')->nullable();

            // Batas ukuran file dalam KB
            $table->unsignedInteger('maksimal_ukuran_kb')->default(2048);

            // Status persyaratan
            $table->boolean('wajib')->default(true);
            $table->boolean('aktif')->default(true);

            // Urutan tampilan pada formulir
            $table->unsignedInteger('urutan')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persyaratan_pkl');
    }
};
