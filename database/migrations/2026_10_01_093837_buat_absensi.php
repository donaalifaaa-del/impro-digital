<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('absensi', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->foreignId('jadwal_id')
            ->constrained('jadwal')
            ->cascadeOnDelete();

        $table->date('tanggal');
        $table->time('jam_masuk');

        $table->string('foto');

        $table->decimal('latitude', 10, 7);
        $table->decimal('longitude', 10, 7);
        $table->decimal('akurasi', 8, 2)->nullable();

        $table->integer('menit_terlambat')->default(0);

        $table->enum('status', [
            'hadir',
            'terlambat',
            'izin',
            'tidak_hadir'
        ]);

        $table->timestamps();

        $table->unique(['user_id', 'tanggal']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('absensi');
}
};
