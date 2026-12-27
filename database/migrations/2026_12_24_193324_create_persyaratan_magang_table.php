
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persyaratan_magang', function (Blueprint $table) {
            $table->id();

            $table->string('nama_persyaratan');
            $table->text('keterangan')->nullable();

            // Dokumen untuk pengajuan atau peserta
            $table->enum('jenis_dokumen', [
                'pengajuan',
                'peserta'
            ]);

            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persyaratan_magang');
    }
};
