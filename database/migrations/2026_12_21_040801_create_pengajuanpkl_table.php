
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_pkl', function (Blueprint $table) {
            $table->id();

            // Nomor referensi pengajuan
            $table->string('nomor_pengajuan')->unique();

            // Jenis pihak yang mengajukan
            $table->enum('jenis_pengaju', ['sekolah', 'siswa']);

            // Identitas sekolah
            $table->string('nama_sekolah');
            $table->string('jurusan');
            $table->text('alamat_sekolah');

            // Identitas pihak pengaju dari sekolah
            $table->string('nama_pengaju')->nullable();
            $table->string('hubungan_pengaju')->nullable();
            $table->string('whatsapp_pengaju')->nullable();

            // Kontak siswa mandiri
            $table->string('whatsapp_siswa')->nullable();

            // Identitas guru pembimbing untuk siswa mandiri
            $table->string('nama_guru_pembimbing')->nullable();
            $table->string('whatsapp_guru_pembimbing')->nullable();

            // Status pengajuan
            $table->enum('status', [
                'menunggu',
                'diproses',
                'diterima',
                'ditolak'
            ])->default('menunggu');

            // Catatan dari admin
            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pkl');
    }
};
