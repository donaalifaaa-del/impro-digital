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
    Schema::create('jadwal_intern', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->foreignId('jadwal_id')
            ->constrained('jadwal')
            ->cascadeOnDelete();

        $table->date('tanggal');

        $table->timestamps();

        $table->unique(['user_id', 'tanggal']);
    });
}
};
