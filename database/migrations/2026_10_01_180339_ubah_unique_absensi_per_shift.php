<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Hapus foreign key user terlebih dahulu
            $table->dropForeign(['user_id']);

            // Hapus unique lama
            $table->dropUnique('absensi_user_id_tanggal_unique');

            // Buat index khusus untuk user_id
            $table->index('user_id', 'absensi_user_id_index');

            // Buat unique baru per shift
            $table->unique(
                ['user_id', 'tanggal', 'jadwal_id'],
                'absensi_user_tanggal_jadwal_unique'
            );

            // Pasang kembali foreign key user
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Hapus foreign key user
            $table->dropForeign(['user_id']);

            // Hapus unique baru
            $table->dropUnique('absensi_user_tanggal_jadwal_unique');

            // Hapus index user_id
            $table->dropIndex('absensi_user_id_index');

            // Kembalikan unique lama
            $table->unique(
                ['user_id', 'tanggal'],
                'absensi_user_id_tanggal_unique'
            );

            // Pasang kembali foreign key user
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('cascade');
        });
    }
};