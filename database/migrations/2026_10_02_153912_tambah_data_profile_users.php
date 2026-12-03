<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('peran');
            $table->string('asal_sekolah')->nullable()->after('foto');
            $table->string('jurusan')->nullable()->after('asal_sekolah');
            $table->string('nis_nim')->nullable()->after('jurusan');
            $table->string('no_hp')->nullable()->after('nis_nim');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->date('tanggal_lahir')->nullable()->after('alamat');
            $table->date('mulai_magang')->nullable()->after('tanggal_lahir');
            $table->date('selesai_magang')->nullable()->after('mulai_magang');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'foto',
                'asal_sekolah',
                'jurusan',
                'nis_nim',
                'no_hp',
                'alamat',
                'tanggal_lahir',
                'mulai_magang',
                'selesai_magang',
            ]);
        });
    }
};