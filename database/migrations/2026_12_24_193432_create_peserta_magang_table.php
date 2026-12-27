
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_magang', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengajuan utama
            $table->foreignId('pengajuan_magang_id')
                ->constrained('pengajuan_magang')
                ->cascadeOnDelete();

            // Identitas mahasiswa
            $table->string('nama_lengkap');
            $table->string('nim');
            $table->string('fakultas');
            $table->string('program_studi');

            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();

            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ])->nullable();

            // Kontak dan alamat
            $table->string('nomor_whatsapp');
            $table->string('email');
            $table->text('alamat');

            // Penanda ketua kelompok
            $table->boolean('is_ketua')->default(false);

            // Status peserta
            $table->enum('status', [
                'aktif',
                'tidak_aktif'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_magang');
    }
};
