<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_magang', function (Blueprint $table) {
            $table->enum('status_penerimaan', [
                'menunggu',
                'diterima',
                'ditolak',
            ])->default('menunggu')->after('is_ketua');

            $table->text('catatan_admin')
                ->nullable()
                ->after('status_penerimaan');
        });
    }

    public function down(): void
    {
        Schema::table('peserta_magang', function (Blueprint $table) {
            $table->dropColumn([
                'status_penerimaan',
                'catatan_admin',
            ]);
        });
    }
};
