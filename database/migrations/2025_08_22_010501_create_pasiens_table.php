<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('nomorRekamMedis')->unique();
            $table->string('namaPasien');
            $table->date('tanggalLahir');
            $table->enum('jenisKelamin', ['L', 'P']);
            $table->text('alamat');
            $table->string('kota');
            $table->string('penyakit')->nullable();
            $table->unsignedBigInteger('idDokter');
            $table->unsignedBigInteger('idRuangan');
            $table->date('tanggalMasuk');
            $table->date('tanggalKeluar')->nullable();
            $table->timestamps();

            // Foreign key
            // $table->foreign('idDokter')->references('id')->on('dokters')->onDelete('cascade');
            // $table->foreign('idRuangan')->references('id')->on('ruangan')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
