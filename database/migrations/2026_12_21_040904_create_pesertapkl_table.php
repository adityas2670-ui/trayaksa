
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_pkl', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengajuan utama
            $table->foreignId('pengajuan_pkl_id')
                ->constrained('pengajuan_pkl')
                ->cascadeOnDelete();

            // Identitas siswa
            $table->string('nama_lengkap');
            $table->string('nis')->nullable();
            $table->string('nisn')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();

            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ])->nullable();

            // Informasi pendidikan
            $table->string('kelas')->nullable();
            $table->string('jurusan');

            // Kontak dan alamat
            $table->string('nomor_whatsapp')->nullable();
            $table->text('alamat')->nullable();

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
        Schema::dropIfExists('peserta_pkl');
    }
};
