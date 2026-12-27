<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah status diproses yang mungkin sudah tersimpan
        // menjadi menunggu agar data tetap valid.
        DB::table('pengajuan_magang')
            ->where('status', 'diproses')
            ->update(['status' => 'menunggu']);

        // Batasi status menjadi tiga pilihan.
        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->enum('status', [
                'menunggu',
                'diterima',
                'ditolak'
            ])->default('menunggu')->change();
        });
    }

    public function down(): void
    {
        // Mengembalikan struktur enum sebelumnya.
        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->enum('status', [
                'menunggu',
                'diproses',
                'diterima',
                'ditolak'
            ])->default('menunggu')->change();
        });
    }
};
