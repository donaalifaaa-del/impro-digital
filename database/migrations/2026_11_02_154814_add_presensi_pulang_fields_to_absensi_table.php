
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {

            // Waktu presensi pulang
            $table->time('jam_pulang')->nullable();

            // Foto dan lokasi saat presensi pulang
            $table->string('foto_pulang')->nullable();
            $table->decimal('latitude_pulang', 10, 7)->nullable();
            $table->decimal('longitude_pulang', 10, 7)->nullable();
            $table->decimal('akurasi_pulang', 10, 2)->nullable();

            // Alasan kepulangan
            $table->string('alasan_pulang')->nullable();
            $table->text('keterangan_pulang')->nullable();

            // Status kepulangan
            $table->string('status_pulang')->nullable();

            // Status pemeriksaan admin
            $table->string('status_verifikasi_pulang')->nullable();

            // Informasi verifikasi admin
            $table->foreignId('diverifikasi_pulang_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('diverifikasi_pulang_pada')->nullable();
            $table->text('catatan_verifikasi_pulang')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {

            $table->dropForeign(['diverifikasi_pulang_oleh']);

            $table->dropColumn([
                'jam_pulang',
                'foto_pulang',
                'latitude_pulang',
                'longitude_pulang',
                'akurasi_pulang',
                'alasan_pulang',
                'keterangan_pulang',
                'status_pulang',
                'status_verifikasi_pulang',
                'diverifikasi_pulang_oleh',
                'diverifikasi_pulang_pada',
                'catatan_verifikasi_pulang',
            ]);
        });
    }
};
