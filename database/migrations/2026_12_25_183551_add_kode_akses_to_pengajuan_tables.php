<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_pkl', function (Blueprint $table) {
            $table->string('kode_akses')->nullable()->after('nomor_pengajuan');
        });

        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->string('kode_akses')->nullable()->after('nomor_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_pkl', function (Blueprint $table) {
            $table->dropColumn('kode_akses');
        });

        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->dropColumn('kode_akses');
        });
    }
};
