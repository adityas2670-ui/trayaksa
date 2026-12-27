<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_pkl', function (Blueprint $table) {

            $table->date('tanggal_mulai_resmi')
                ->nullable()
                ->after('tanggal_selesai');

            $table->date('tanggal_selesai_resmi')
                ->nullable()
                ->after('tanggal_mulai_resmi');

        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_pkl', function (Blueprint $table) {

            $table->dropColumn([
                'tanggal_mulai_resmi',
                'tanggal_selesai_resmi',
            ]);

        });
    }
};
