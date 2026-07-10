<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique(); // Nomor Induk Pegawai (Unik, tidak boleh kembar)
            $table->string('name');         // Nama Lengkap Guru
            $table->string('subject');      // Mata Pelajaran yang diampu (misal: Matematika)
            $table->string('phone');        // Nomor Telepon/WhatsApp
            $table->text('address');        // Alamat Tempat Tinggal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};