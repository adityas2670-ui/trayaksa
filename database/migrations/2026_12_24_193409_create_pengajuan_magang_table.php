
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_magang', function (Blueprint $table) {
            $table->id();

            // Nomor referensi pengajuan
            $table->string('nomor_pengajuan')->unique();

            // Jenis pengajuan
            $table->enum('jenis_pengajuan', [
                'mandiri',
                'kelompok'
            ]);

            // Identitas universitas
            // Satu pengajuan hanya memiliki satu universitas.
            $table->string('nama_universitas');
            $table->text('alamat_universitas');

            // Periode yang diajukan
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            // Jadwal resmi dari admin
            $table->date('tanggal_mulai_resmi')->nullable();
            $table->date('tanggal_selesai_resmi')->nullable();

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
        Schema::dropIfExists('pengajuan_magang');
    }
};
