<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('face_registrations', function (Blueprint $table) {
            $table->id();

            // Identitas peserta magang
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Foto referensi wajah
            $table->string('foto_wajah');

            // Persetujuan penggunaan data biometrik
            $table->timestamp('persetujuan_pada')->nullable();

            // Status pendaftaran
            $table->string('status', 20)->default('pending')->index();

            // Pemeriksaan oleh admin
            $table->text('catatan_admin')->nullable();

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('diverifikasi_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('face_registrations');
    }
};
