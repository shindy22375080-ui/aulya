<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_perpustakaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perpustakaan');
            $table->string('nama_sekolah')->nullable();
            $table->text('sambutan')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('jam_operasional')->nullable();
            $table->unsignedInteger('lama_pinjam_hari')->default(7);
            $table->unsignedInteger('denda_per_hari')->default(500);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_perpustakaan');
    }
};
