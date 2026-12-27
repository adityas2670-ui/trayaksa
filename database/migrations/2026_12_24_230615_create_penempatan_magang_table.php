
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penempatan_magang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peserta_magang_id')
                ->constrained('peserta_magang')
                ->cascadeOnDelete();

            $table->foreignId('lokasi_penempatan_id')
                ->constrained('lokasi_penempatan')
                ->restrictOnDelete();

            $table->enum('status', [
                'aktif',
                'dipindahkan'
            ])->default('aktif');

            $table->timestamps();

            $table->index(['peserta_magang_id', 'status']);
            $table->index(['lokasi_penempatan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatan_magang');
    }
};
