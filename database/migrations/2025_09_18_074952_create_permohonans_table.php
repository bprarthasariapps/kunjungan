<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('akun_sosmed')->nullable();
            $table->string('nomor_hp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->enum('status', ['belum diverifikasi', 'sudah diverifikasi'])->default('belum diverifikasi');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('permohonans');
    }
};
